<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RestaurantTable;
use App\Models\MeetingRoom;
use App\Models\ClosedDate;
use App\Models\RoomStock;
use App\Models\TableStock;
use App\Models\MeetingStock;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Carbon\Carbon;


Route::get('/dashboard', function () {
    if (!auth()->check()) return redirect()->route('login');

    if (in_array(auth()->user()->role, ['admin', 'receptionist'])) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('tamu.dashboard');
})->name('dashboard');

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('home');

Route::get('/tentang-kami', function () { return view('about'); })->name('about');
Route::get('/lokasi', function () { return view('location'); })->name('location');
Route::get('/kontak', function () { return view('contact'); })->name('contact');
Route::post('/kontak', function (Request $request) { return back()->with('success', 'Pesan terkirim!'); })->name('contact.send');

// ROUTE REGISTRASI TAMU (GUEST ONLY)
Route::middleware('guest')->group(function () {
    // Route ini memanggil fungsi create() untuk menampilkan form registrasi
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    // Route ini memanggil fungsi store() untuk proses simpan & kirim OTP WA/Email
    Route::post('register', [RegisteredUserController::class, 'store']);
});

// ROUTE VERIFIKASI & KIRIM ULANG OTP WHATSAPP
Route::middleware(['auth'])->group(function () {
    Route::get('/verify-otp', [OtpController::class, 'show'])->name('otp.verify');
    Route::post('/verify-otp', [OtpController::class, 'verify'])->name('otp.submit');
    Route::post('/resend-otp', [OtpController::class, 'resend'])->name('otp.resend');
});


// --- API CEK STOK & HARGA REAL-TIME ---
Route::get('/api/cek-stok-tanggal', function (Request $request) {
    $date = $request->query('date');
    $type = $request->query('type');

    // 1. Cek apakah tanggal ditutup
    $isClosed = ClosedDate::where('date', $date)
        ->where(function($q) use ($type) {
            $q->where('type', 'all')
              ->orWhere('type', $type)
              ->orWhere('type', ($type == 'meja' ? 'meja_restoran' : ($type == 'meeting' ? 'ruang_meeting' : '')));
        })->exists();

    if ($isClosed) return response()->json(['is_closed' => true]);

    // 2. Logika Stok & Harga Kamar (SINKRON DENGAN MASTER & UPDATE HARIAN)
    if ($type == 'kamar') {
        $tipeKamar = Room::select('room_type')->groupBy('room_type')->get();
        $results = ['is_closed' => false];
        foreach ($tipeKamar as $tk) {
            $kamarFisik = Room::where('room_type', $tk->room_type)->first();
            $stokHarian = RoomStock::where('date', $date)->where('room_type', $tk->room_type)->first();
            $kuota = $stokHarian ? $stokHarian->quota : Room::where('room_type', $tk->room_type)->count();
            $terpakai = Reservation::where('reservation_type', 'kamar')
                ->whereIn('status', ['pending', 'confirmed'])
                ->whereDate('start_time', '<=', $date)
                ->whereDate('end_time', '>', $date)
                ->whereIn('item_id', function($q) use ($tk) {
                    $q->select('id')->from('rooms')->where('room_type', $tk->room_type);
                })->count();

            $results[$tk->room_type] = max(0, $kuota - $terpakai);
            $results['price_' . $tk->room_type] = ($stokHarian && $stokHarian->price > 0) ? $stokHarian->price : ($kamarFisik->price ?? 0);
        }
        return response()->json($results);
    }

    // 3. Logika Stok Meja/Meeting (FIXED: SINKRON DENGAN ALLOTMENT)
    $tipeDb = ($type == 'meja' ? 'meja_restoran' : 'ruang_meeting');

    // Ambil stok dari update harian, jika tidak ada > ke jumlah fisik
    if ($type == 'meja') {
        $stokH = TableStock::where('date', $date)->first();
        $quota = $stokH ? $stokH->quota : RestaurantTable::count();
    } else {
        $stokM = MeetingStock::where('date', $date)->first();
        $quota = $stokM ? $stokM->quota : MeetingRoom::count();
    }

    $bookedIds = Reservation::where('reservation_type', $tipeDb)
        ->whereIn('status', ['pending', 'confirmed'])
        ->whereDate('start_time', '<=', $date)
        ->whereDate('end_time', '>', $date)
        ->pluck('item_id')->map(fn($id) => (string)$id)->toArray();

    $res = [
        'is_closed' => false,
        'booked_ids' => $bookedIds,
        'quota' => $quota
    ];

    // HUBUNGKAN HARGA MEETING (SINKRON KE MASTER/UPDATE HARIAN)
    if($type == 'meeting') {
        $stokM = MeetingStock::where('date', $date)->first();
        $fisikM = MeetingRoom::first();
        $res['price_all_meeting'] = ($stokM && $stokM->price > 0) ? $stokM->price : ($fisikM->price_per_hour ?? 0);
    }

    return response()->json($res);
});

// AREA ADMIN & RECEPTIONIST (HAK AKSES TERFILTER)
Route::middleware(['auth', 'role:admin,receptionist'])->prefix('admin')->name('admin.')->group(function () {

    // AREA DASHBOARD ADMIN (LOGIKA PENGURANGAN STOK) ---
Route::get('/dashboard', function (Request $request) {
    $hariIni = now()->format('Y-m-d');

    // HITUNG STOK KAMAR
    $tipeKamarFisik = Room::select('room_type', DB::raw('COUNT(*) as total'))->groupBy('room_type')->get();
    $sisaKamarTotal = 0;
    $hargaKamarRealTime = [];

    foreach ($tipeKamarFisik as $tk) {
        $masterKamar = Room::where('room_type', $tk->room_type)->first();
        $stokKhusus = RoomStock::where('date', $hariIni)->where('room_type', $tk->room_type)->first();

        // Ambil STOK harian (UPDATE HARIAN)
        $kuotaHarian = $stokKhusus ? $stokKhusus->quota : $tk->total;

        // Hitung yang sudah dibooking untuk tipe ini hari ini (Pending & Confirmed tetap mengurangi stok)
        $terpakai = Reservation::where('reservation_type', 'kamar')
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('start_time', '<=', $hariIni)
            ->whereDate('end_time', '>', $hariIni)
            ->whereIn('item_id', function($q) use ($tk) {
                $q->select('id')->from('rooms')->where('room_type', $tk->room_type);
            })->count();

        $sisaKamarTotal += max(0, $kuotaHarian - $terpakai);
        $hargaKamarRealTime[$tk->room_type] = ($stokKhusus && $stokKhusus->price > 0) ? $stokKhusus->price : ($masterKamar->price ?? 0);
    }

    // HITUNG STOK MEJA RESTORAN
    $allotMeja = TableStock::where('date', $hariIni)->first();
    $qMejaMax = $allotMeja ? $allotMeja->quota : RestaurantTable::count();
    $mejaTerpakai = Reservation::where('reservation_type', 'meja_restoran')
        ->whereIn('status', ['pending', 'confirmed'])
        ->whereDate('start_time', $hariIni)
        ->count();
    $sisaMeja = max(0, $qMejaMax - $mejaTerpakai);

    // HITUNG STOK RUANG MEETING
    $allotMeet = MeetingStock::where('date', $hariIni)->first();
    $qMeetMax = $allotMeet ? $allotMeet->quota : MeetingRoom::count();
    $meetTerp = Reservation::where('reservation_type', 'ruang_meeting')
        ->whereIn('status', ['pending', 'confirmed'])
        ->whereDate('start_time', '<=', $hariIni)
        ->whereDate('end_time', '>', $hariIni)
        ->count();
    $sisaMeeting = max(0, $qMeetMax - $meetTerp);

    $recentReservations = Reservation::with('user')
        ->where('status', 'pending')
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();

    if ($request->ajax()) {
        return response()->json([
            'prices' => $hargaKamarRealTime,
            'total_rooms' => $sisaKamarTotal,
            'total_tables' => $sisaMeja,
            'total_meetings' => $sisaMeeting,
            'antrean' => Reservation::where('status', 'pending')->count()
        ]);
    }

    return view('admin.dashboard', [
        'todayCheckIn' => Reservation::whereDate('start_time', $hariIni)->where('status', 'confirmed')->count(),
        'antreanMasuk' => Reservation::where('status', 'pending')->count(),
        'recentReservations' => $recentReservations,
        'totalRooms' => $sisaKamarTotal,
        'totalTables' => $sisaMeja,
        'totalMeetings' => $sisaMeeting,
        'hargaKamarRealTime' => $hargaKamarRealTime
    ]);
})->name('dashboard');

   // MONITORING & KALENDER
Route::get('/monitoring-reservasi', function (Request $request) {
    $month = $request->query('month', date('m'));
    $year = $request->query('year', date('Y'));
    $dateObj = Carbon::createFromDate($year, $month, 1);
    $allReservations = Reservation::with('user')
        ->whereIn('status', ['pending', 'confirmed'])
        ->get();

    $calendarData = [];
    $tipeKamarFisik = Room::select('room_type', DB::raw('COUNT(*) as total'))->groupBy('room_type')->get();

    for ($i = 1; $i <= $dateObj->daysInMonth; $i++) {
        $curr = $dateObj->copy()->day($i)->format('Y-m-d');

        // HITUNG STOK MAKSIMAL (UPDATE HARIAN)
        $stK_Max = 0;
        foreach ($tipeKamarFisik as $tk) {
            $sc = RoomStock::where('date', $curr)->where('room_type', $tk->room_type)->first();
            $stK_Max += ($sc ? $sc->quota : $tk->total);
        }

        $sTable = TableStock::where('date', $curr)->first();
        $qTable_Max = $sTable ? $sTable->quota : RestaurantTable::count();

        $sMeet = MeetingStock::where('date', $curr)->first();
        $qMeet_Max = $sMeet ? $sMeet->quota : MeetingRoom::count();

        // HITUNG JUMLAH YANG SUDAH TERESERVASI
        $kamarTerpakai = Reservation::where('reservation_type', 'kamar')
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('start_time', '<=', $curr)
            ->whereDate('end_time', '>', $curr)
            ->count();

        $mejaTerpakai = Reservation::where('reservation_type', 'meja_restoran')
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('start_time', $curr)
            ->count();

        $meetingTerpakai = Reservation::where('reservation_type', 'ruang_meeting')
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('start_time', $curr)
            ->count();

        // SIMPAN HASIL PENGURANGAN (STOK AKHIR)
        $calendarData[$i] = [
            'kamar' => max(0, $stK_Max - $kamarTerpakai),
            'meja' => max(0, $qTable_Max - $mejaTerpakai),
            'meeting' => max(0, $qMeet_Max - $meetingTerpakai)
        ];
    }

    return view('admin.monitoring', [
        'month' => $month,
        'year' => $year,
        'currentMonthName' => $dateObj->translatedFormat('F'),
        'daysInMonth' => $dateObj->daysInMonth,
        'firstDayOfWeek' => $dateObj->dayOfWeekIso,
        'prevMonthUrl' => route('admin.monitoring', ['month' => $dateObj->copy()->subMonth()->format('m'), 'year' => $dateObj->copy()->subMonth()->format('Y')]),
        'nextMonthUrl' => route('admin.monitoring', ['month' => $dateObj->copy()->addMonth()->format('m'), 'year' => $dateObj->copy()->addMonth()->format('Y')]),
        'calendarData' => $calendarData,
        'allReservations' => $allReservations,
        'riwayatBatal' => Reservation::whereIn('status', ['canceled', 'rejected'])->orderBy('created_at', 'desc')->take(10)->get(),
        'kamar' => $allReservations->where('reservation_type', 'kamar'),
        'meja' => $allReservations->where('reservation_type', 'meja_restoran'),
        'meeting' => $allReservations->where('reservation_type', 'ruang_meeting')
    ]);
})->name('monitoring');

    // LOGIKA LAPORAN
Route::get('/laporan', function (Request $request) {
    $query = Reservation::with('user')->where('status', 'confirmed');

    // Filter Harian
    if ($request->filled('date')) {
        $query->whereDate('created_at', $request->date);
    }

    // Filter Bulanan
    if ($request->filled('month') && $request->month != 'all') {
        $query->whereMonth('created_at', $request->month)
              ->whereYear('created_at', date('Y'));
    }

    $laporan = $query->orderBy('created_at', 'desc')->get();

    return view('admin.laporan', compact('laporan'));
})->name('laporan');

    Route::patch('/reservations/{id}/{status}', function (Request $request, $id, $status) {
        Reservation::findOrFail($id)->update(['status' => $status]);
        return back()->with('success', "Status diperbarui menjadi $status.");
    })->name('reservations.status');

    Route::post('/reservations/accept-all/{type}', function ($type) {
        Reservation::where('reservation_type', $type)->where('status', 'pending')->update(['status' => 'confirmed']);
        return back()->with('success', "Semua antrean $type berhasil disetujui.");
    })->name('reservations.acceptAll');

    Route::post('/reservations/reject-all/{type}', function ($type) {
        Reservation::where('reservation_type', $type)->where('status', 'pending')->update(['status' => 'rejected']);
        return back()->with('success', "Semua antrean $type berhasil ditolak.");
    })->name('reservations.rejectAll');


    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/buat-akun', [UserController::class, 'create'])->name('users.create');
        Route::post('/buat-akun', [UserController::class, 'store'])->name('users.store');
        Route::get('/daftar-tamu', [UserController::class, 'indexTamu'])->name('users.guests');
        Route::delete('/buat-akun/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::delete('rooms/reset-stock', [RoomController::class, 'resetStock'])->name('rooms.reset-stock');
        Route::delete('rooms-truncate/all', [RoomController::class, 'truncateRooms'])->name('rooms.truncate');
        Route::delete('tables/reset-stock', [RoomController::class, 'resetTableStock'])->name('tables.reset-stock');
        Route::delete('tables-truncate/all', [RoomController::class, 'truncateTables'])->name('tables.truncate');
        Route::delete('meetings/reset-stock', [RoomController::class, 'resetMeetingStock'])->name('meetings.reset-stock');
        Route::delete('meetings-truncate/all', [RoomController::class, 'truncateMeetings'])->name('meetings.truncate');
        Route::delete('rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');
        Route::delete('tables/{table}', [RoomController::class, 'destroyTable'])->name('tables.destroy');
        Route::delete('meetings/{meeting}', [RoomController::class, 'destroyMeeting'])->name('meetings.destroy');
        Route::get('rooms', [RoomController::class, 'index'])->name('rooms.index');
        Route::post('rooms', [RoomController::class, 'store'])->name('rooms.store');
        Route::post('rooms/generate-stock', [RoomController::class, 'generateStock'])->name('generate-stock');
        Route::post('tables', [RoomController::class, 'storeTable'])->name('tables.store');
        Route::post('tables/generate-stock', [RoomController::class, 'generateTableStock'])->name('tables.generate-stock');
        Route::post('meetings', [RoomController::class, 'storeMeeting'])->name('meetings.store');
        Route::post('meetings/generate-stock', [RoomController::class, 'generateMeetingStock'])->name('meetings.generate-stock');
        Route::get('rooms/prices', [RoomController::class, 'pricesIndex'])->name('rooms.prices');
        Route::post('rooms/update-price', [RoomController::class, 'updatePrice'])->name('rooms.update-price');
        Route::post('meetings/update-price', [RoomController::class, 'updateMeetingPrice'])->name('meetings.update-price');

        // KONTROL RESERVASI
        Route::get('/kontrol-reservasi', function () {
            return view('admin.kontrol', ['statusBuka' => Cache::get('reservasi_buka', true), 'dates' => ClosedDate::orderBy('date', 'asc')->get()]);
        })->name('kontrol');
        Route::post('/kontrol-reservasi/toggle', function (Request $request) { Cache::put('reservasi_buka', $request->status === 'buka'); return back()->with('success', 'Status operasional diubah!'); })->name('kontrol.toggle');
        Route::post('/kontrol-reservasi/date', function (Request $request) { ClosedDate::create($request->all()); return back()->with('success', 'Tanggal berhasil ditutup!'); })->name('kontrol.date.store');
        Route::delete('/kontrol-reservasi/date/{id}', function ($id) { ClosedDate::findOrFail($id)->delete(); return back()->with('success', 'Tanggal dibuka kembali!'); })->name('kontrol.date.delete');
    });
});


// DASHBOARD TAMU
Route::middleware(['auth', 'role:tamu', 'verified'])->prefix('tamu')->name('tamu.')->group(function () {

    Route::get('/dashboard', function () {

        // PROTEKSI WHATSAPP OTP
        if (auth()->user()->phone_verified_at == null) {
            return redirect()->route('otp.verify');
        }
        $hariIni = now()->format('Y-m-d');
        $tipeKamarFisik = Room::select('room_type', DB::raw('COUNT(*) as total'))->groupBy('room_type')->get();
        $stokK = 0;
        foreach ($tipeKamarFisik as $tk) {
            $sc = RoomStock::where('date', $hariIni)->where('room_type', $tk->room_type)->first();
            $terpakai = Reservation::where('reservation_type', 'kamar')->whereIn('status', ['pending', 'confirmed'])
                ->whereDate('start_time', '<=', $hariIni)->whereDate('end_time', '>=', $hariIni)
                ->whereIn('item_id', function($q) use ($tk) { $q->select('id')->from('rooms')->where('room_type', $tk->room_type); })->count();
            $stK = $sc ? $sc->quota : $tk->total;
            $stokK += max(0, $stK - $terpakai);
        }

        // Dashboard Tamu Meja & Meeting
        $allotMeja = TableStock::where('date', $hariIni)->first();
        $qMeja = $allotMeja ? $allotMeja->quota : RestaurantTable::count();

        $allotMeet = MeetingStock::where('date', $hariIni)->first();
        $qMeet = $allotMeet ? $allotMeet->quota : MeetingRoom::count();

        return view('tamu.dashboard', [
            'stokKamar' => $stokK,
            'stokMeja' => max(0, $qMeja - Reservation::where('reservation_type', 'meja_restoran')->whereIn('status', ['pending', 'confirmed'])->whereDate('start_time', $hariIni)->count()),
            'stokMeeting' => max(0, $qMeet - Reservation::where('reservation_type', 'ruang_meeting')->whereIn('status', ['pending', 'confirmed'])->whereDate('start_time', '<=', $hariIni)->whereDate('end_time', '>=', $hariIni)->count())
        ]);
    })->name('dashboard');

    Route::get('/reservasi/{jenis}', function ($jenis) {
        $hariIni = now()->format('Y-m-d');
        $items = collect();
        if ($jenis == 'kamar') {
            $rooms = Room::select('room_type', 'price', DB::raw('MIN(id) as id'))->groupBy('room_type', 'price')->get();
            foreach ($rooms as $item) {
                $sc = RoomStock::where('date', $hariIni)->where('room_type', $item->room_type)->first();
                $item->price = ($sc && $sc->price > 0) ? $sc->price : $item->price;
                $terp = Reservation::where('reservation_type', 'kamar')->whereIn('status', ['pending', 'confirmed'])->whereDate('start_time', '<=', $hariIni)->whereDate('end_time', '>=', $hariIni)
                        ->whereIn('item_id', function($q) use ($item) { $q->select('id')->from('rooms')->where('room_type', $item->room_type); })->count();
                $item->stok_tersedia = max(0, ($sc ? $sc->quota : Room::where('room_type', $item->room_type)->count()) - $terp);
                $items->push($item);
            }
            $items = $items->sortBy(fn($r) => ['Superior' => 1, 'Deluxe' => 2, 'Junior Suite' => 3][$r->room_type] ?? 99)->values();
        } elseif ($jenis == 'meeting') {
            $items = MeetingRoom::all();
            $scM = MeetingStock::where('date', $hariIni)->first();
            foreach ($items as $item) { $item->price_per_hour = ($scM && $scM->price > 0) ? $scM->price : $item->price_per_hour; }
        } else {
            $items = RestaurantTable::orderBy('table_number', 'asc')->get();
        }
        return view('tamu.reservasi', [
            'jenis' => $jenis,
            'judul' => ($jenis == 'meeting' ? 'Ruang Meeting' : ($jenis == 'meja' ? 'Meja Restoran' : 'Kamar Hotel')),
            'tipeDb' => ($jenis == 'meja' ? 'meja_restoran' : ($jenis == 'meeting' ? 'ruang_meeting' : 'kamar')),
            'items' => $items
        ]);
    })->name('reservasi');

  Route::post('/reservasi/store', function (Request $request) {
    if ($request->reservation_type == 'kamar') {
        $checkin = \Carbon\Carbon::parse($request->start_time);
        $checkout = \Carbon\Carbon::parse($request->end_time);

        if ($checkout->lessThanOrEqualTo($checkin)) {
            return back()->with('error', 'Gagal! Check-out harus minimal 1 hari setelah Check-in.');
        }
    }

    // LOGIKA PENGURANGAN STOK
    // Jika tipe kamar, ambil quantity dari input number.
    // Jika meja/meeting, ambil dari jumlah checkbox yang dicentang.
    if ($request->reservation_type == 'kamar') {
        $qty = $request->quantity ?? 1;
        $itemId = $request->item_id;

        // Ambil ID kamar lain yang tipenya sama
        $roomMaster = Room::find($itemId);
        $availableRoomIds = Room::where('room_type', $roomMaster->room_type)
            ->pluck('id')
            ->toArray();

        for ($i = 0; $i < $qty; $i++) {
            if (isset($availableRoomIds[$i])) {
                Reservation::create([
                    'user_id' => auth()->id(),
                    'reservation_type' => 'kamar',
                    'item_id' => $availableRoomIds[$i],
                    'start_time' => $request->start_time,
                    'end_time' => $request->end_time,
                    'status' => 'pending',
                    'note' => $request->note
                ]);
            }
        }
    } else {
        // UNTUK MEJA / MEETING (Berdasarkan Checkbox)
        $ids = $request->item_ids ?? [$request->item_id];
        foreach ($ids as $id) {
            if ($id) {
                Reservation::create([
                    'user_id' => auth()->id(),
                    'reservation_type' => $request->reservation_type,
                    'item_id' => $id,
                    'start_time' => $request->start_time,
                    'end_time' => $request->end_time ?? $request->start_time,
                    'status' => 'pending',
                    'note' => $request->note
                ]);
            }
        }
    }
    return redirect()->route('tamu.riwayat')->with('success', 'Reservasi berhasil! Pantau Reservasi Kamu Disini.');
})->name('reservasi.store');

        Route::patch('/reservasi/cancel/{id}', function (Request $request, $id) {
            $ids = $request->mass_cancel_ids ?? [$id];
            Reservation::whereIn('id', $ids)->where('user_id', auth()->id())->update(['status' => 'canceled']);
            return back()->with('success', 'Reservasi berhasil dibatalkan.');
        })->name('reservasi.cancel');

        Route::get('/riwayat', function () {
            return view('tamu.riwayat', ['reservations' => Reservation::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get()]);
        })->name('riwayat');
    });

    Route::get('/gas-pol-database', function () {
        try {
            DB::statement("ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check");
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role IN ('admin', 'tamu', 'receptionist'))");
            return "<h1>DATABASE SIAP!</h1>";
        } catch (\Exception $e) { return $e->getMessage(); }
    });

require __DIR__.'/auth.php';
