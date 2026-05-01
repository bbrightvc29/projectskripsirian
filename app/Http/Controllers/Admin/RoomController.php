<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomStock;
use App\Models\RestaurantTable;
use App\Models\TableStock;
use App\Models\MeetingRoom;
use App\Models\MeetingStock;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class RoomController extends Controller
{
    protected $limits = [
        'kamar' => ['Superior' => 54, 'Deluxe' => 4, 'Junior Suite' => 4],
        'meja' => 15,
        'meeting' => 4
    ];

    // --- SISTEM SINKRONISASI OTOMATIS ---
    private function syncTableQuota()
    {
        $currentPhysicalCount = RestaurantTable::count();
        TableStock::where('date', '>=', date('Y-m-d'))->update(['quota' => $currentPhysicalCount]);
    }

    private function syncMeetingQuota()
    {
        $currentPhysicalCount = MeetingRoom::count();
        MeetingStock::where('date', '>=', date('Y-m-d'))->update(['quota' => $currentPhysicalCount]);
    }

    public function index(Request $request)
    {
        $rooms = Room::orderBy('room_number')->get();
        $tables = RestaurantTable::orderBy('table_number')->get();
        $meetings = MeetingRoom::orderBy('room_name')->get();
        return view('admin.rooms.index', compact('rooms', 'tables', 'meetings'));
    }

    public function pricesIndex()
    {
        return view('admin.rooms.prices');
    }

    public function updateStatus(Request $request, $id, $status)
    {
        $res = Reservation::findOrFail($id);
        $res->update(['status' => $status]);
        $item = null;
        if ($res->reservation_type == 'kamar') { $item = Room::find($res->item_id); }
        elseif ($res->reservation_type == 'meja_restoran') { $item = RestaurantTable::find($res->item_id); }
        elseif ($res->reservation_type == 'ruang_meeting') { $item = MeetingRoom::find($res->item_id); }

        if ($item) {
            if ($status == 'confirmed') { $item->update(['status' => 'booked']); }
            elseif (in_array($status, ['canceled', 'rejected'])) { $item->update(['status' => 'available']); }
        }
        return back()->with('success', "Sukses");
    }


    //  KELOLA STOK KAMAR
    public function generateStock(Request $request)
    {
        $request->validate(['room_type' => 'required|in:Superior,Deluxe,Junior Suite', 'start_date' => 'required|date', 'end_date' => 'required|date|after_or_equal:start_date', 'quota' => 'required|integer|min:0']);
        $tipe = $request->room_type; $kuota = $request->quota;
        if ($kuota > $this->limits['kamar'][$tipe]) return back()->with('error', "Gagal! Jumlah Kamar melebihi Kapasitas");

        $hariDiproses = 0;
        for ($date = Carbon::parse($request->start_date); $date->lte(Carbon::parse($request->end_date)); $date->addDay()) {
            RoomStock::updateOrCreate(['room_type' => $tipe, 'date' => $date->format('Y-m-d')], ['quota' => $kuota]);
            $hariDiproses++;
        }
        return back()->with('success', "Berhasil! Jumlah Kamar $tipe telah diperbarui");
    }

    public function updatePrice(Request $request)
    {
        if (!Schema::hasColumn('room_stocks', 'price')) {
            Schema::table('room_stocks', function ($table) {
                $table->integer('price')->nullable();
            });
        }

        $request->validate(['room_type' => 'required|in:Superior,Deluxe,Junior Suite', 'start_date' => 'required|date', 'end_date' => 'required|date|after_or_equal:start_date', 'new_price' => 'required|numeric|min:0']);
        $tipe = $request->room_type; $hargaBaru = round($request->new_price); $baseQuota = Room::where('room_type', $tipe)->count();
        if ($baseQuota == 0) return back()->with('error', "Gagal! Belum ada kamar");

        $hariDiproses = 0;
        for ($date = Carbon::parse($request->start_date); $date->lte(Carbon::parse($request->end_date)); $date->addDay()) {
            $stock = RoomStock::firstOrNew(['room_type' => $tipe, 'date' => $date->format('Y-m-d')]);
            if (!$stock->exists) $stock->quota = $baseQuota;
            $stock->price = $hargaBaru; $stock->save();
            $hariDiproses++;
        }
        return back()->with('success', "Berhasil!");
    }


    // KELOLA STOK MEJA RESTORAN
    public function generateTableStock(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'quota' => 'required|integer|min:0'
        ]);

        $physicalLimit = RestaurantTable::count();
        if ($request->quota > $physicalLimit) {
            return back()->with('error', "Gagal! Jumlah Meja melebihi Kapasitas");
        }

        $hariDiproses = 0;
        for ($date = Carbon::parse($request->start_date); $date->lte(Carbon::parse($request->end_date)); $date->addDay()) {
            TableStock::updateOrCreate(
                ['date' => $date->format('Y-m-d')],
                ['quota' => $request->quota]
            );
            $hariDiproses++;
        }
        return back()->with('success', "Berhasil!");
    }


    // KELOLA STOK RUANG MEETING
    public function generateMeetingStock(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'quota' => 'required|integer|min:0'
        ]);

        $physicalLimit = MeetingRoom::count();
        if ($request->quota > $physicalLimit) {
            return back()->with('error', "Gagal! Jumlah Ruangan melebihi Kapasitas");
        }

        $hariDiproses = 0;
        for ($date = Carbon::parse($request->start_date); $date->lte(Carbon::parse($request->end_date)); $date->addDay()) {
            MeetingStock::updateOrCreate(
                ['date' => $date->format('Y-m-d')],
                ['quota' => $request->quota]
            );
            $hariDiproses++;
        }
        return back()->with('success', "Berhasil!");
    }

    public function updateMeetingPrice(Request $request)
    {
        if (!Schema::hasColumn('meeting_stocks', 'price')) {
            Schema::table('meeting_stocks', function ($table) {
                $table->integer('price')->nullable();
            });
        }

        $request->validate(['start_date' => 'required|date', 'end_date' => 'required|date|after_or_equal:start_date', 'new_price' => 'required|numeric|min:0']);
        $baseQuota = MeetingRoom::count();
        if ($baseQuota == 0) return back()->with('error', "Gagal! Belum ada stok ruang meeting.");

        $hariDiproses = 0;
        for ($date = Carbon::parse($request->start_date); $date->lte(Carbon::parse($request->end_date)); $date->addDay()) {
            $stock = MeetingStock::firstOrNew(['date' => $date->format('Y-m-d')]);
            if (!$stock->exists) $stock->quota = $baseQuota;
            $stock->price = round($request->new_price); $stock->save();
            $hariDiproses++;
        }
        return back()->with('success', "Berhasil!");
    }


    // BUTTON RESET STOK HARIAN
    public function resetStock(Request $request) {
        RoomStock::query()->delete();
        return back()->with('success', 'Jumlah kamar sudah dikembalikan seperti semula');
    }

    public function resetTableStock() {
        TableStock::query()->delete();
        $this->syncTableQuota();
        return back()->with('success', 'Jumlah meja sudah dikembalikan seperti semula');
    }

    public function resetMeetingStock() {
        MeetingStock::query()->delete();
        $this->syncMeetingQuota();
        return back()->with('success', 'Jumlah ruangan sudah dikembalikan seperti semula');
    }


    // CRUD MASTER STOK
    public function store(Request $request)
    {
        $request->validate(['prefix' => 'required|string|max:10', 'jumlah' => 'required|integer|min:1', 'room_type' => 'required|in:Superior,Deluxe,Junior Suite', 'price' => 'required|numeric|min:0']);
        $tipe = $request->room_type; $jumlahBaru = $request->jumlah; $maxBoleh = $this->limits['kamar'][$tipe]; $stokSekarang = Room::where('room_type', $tipe)->count();
        if (($stokSekarang + $jumlahBaru) > $maxBoleh) return back()->with('error', "Gagal! Jumlah Kamar melebihi Kapasitas");
        for ($i = 1; $i <= $jumlahBaru; $i++) {
            $nextNum = Room::where('room_type', $tipe)->count() + 1;
            $nomorKamar = strtoupper($request->prefix) . '-' . str_pad($nextNum, 2, '0', STR_PAD_LEFT);
            if (!Room::where('room_number', $nomorKamar)->exists()) { Room::create(['room_number' => $nomorKamar, 'room_type' => $tipe, 'price' => round($request->price), 'status' => 'available']); }
        }
        return back()->with('success', "Kamar Berhasil ditambahkan!");
    }

    public function destroy(Room $room)
    {
        if (Reservation::where('reservation_type', 'kamar')->where('item_id', $room->id)->whereIn('status', ['pending', 'confirmed'])->exists()) return back()->with('error', "Gagal! Ada reservasi aktif.");
        $room->delete(); return back()->with('success', 'Berhasil dihapus!');
    }

    public function storeTable(Request $request)
    {
        $request->validate(['prefix' => 'required|string|max:20', 'jumlah' => 'required|integer|min:1', 'capacity' => 'required|integer|min:1']);
        if ((RestaurantTable::count() + $request->jumlah) > $this->limits['meja']) return back()->with('error', "Gagal! Jumlah Meja melebihi Kapasitas");
        for ($i = 1; $i <= $request->jumlah; $i++) {
            $nextNum = RestaurantTable::count() + 1;
            $nomorMeja = trim($request->prefix) . ' ' . str_pad($nextNum, 2, '0', STR_PAD_LEFT);
            if (!RestaurantTable::where('table_number', $nomorMeja)->exists()) { RestaurantTable::create(['table_number' => $nomorMeja, 'capacity' => $request->capacity, 'status' => 'available']); }
        }
        $this->syncTableQuota();
        return back()->with('success', "Meja Berhasil ditambahkan!");
    }

    public function destroyTable(RestaurantTable $table)
    {
        if (Reservation::where('reservation_type', 'meja_restoran')->where('item_id', $table->id)->whereIn('status', ['pending', 'confirmed'])->exists()) return back()->with('error', "Gagal!");
        $table->delete();
        $this->syncTableQuota();
        return back()->with('success', 'Berhasil dihapus!');
    }

    public function storeMeeting(Request $request)
    {
        $request->validate(['prefix' => 'required|string|max:50', 'jumlah' => 'required|integer|min:1', 'capacity' => 'required|integer|min:1', 'price_per_hour' => 'required|numeric|min:0']);
        if ((MeetingRoom::count() + $request->jumlah) > $this->limits['meeting']) return back()->with('error', "Gagal! Jumlah Ruangan melebihi Kapasitas");
        for ($i = 1; $i <= $request->jumlah; $i++) {
            $nextNum = MeetingRoom::count() + 1;
            $namaRuang = trim($request->prefix) . ' ' . str_pad($nextNum, 2, '0', STR_PAD_LEFT);
            if (!MeetingRoom::where('room_name', $namaRuang)->exists()) { MeetingRoom::create(['room_name' => $namaRuang, 'capacity' => $request->capacity, 'price_per_hour' => round($request->price_per_hour), 'status' => 'available']); }
        }
        $this->syncMeetingQuota();
        return back()->with('success', "Ruangan Berhasil ditambahkan!");
    }

    public function destroyMeeting(MeetingRoom $meeting)
    {
        if (Reservation::where('reservation_type', 'ruang_meeting')->where('item_id', $meeting->id)->whereIn('status', ['pending', 'confirmed'])->exists()) return back()->with('error', "Gagal!");
        $meeting->delete();
        $this->syncMeetingQuota();
        return back()->with('success', 'Berhasil dihapus!');
    }

    public function truncateRooms() { Room::query()->delete(); return back()->with('success', 'Berhasil dikosongkan!'); }
    public function truncateTables() { RestaurantTable::query()->delete(); $this->syncTableQuota(); return back()->with('success', 'Berhasil dikosongkan!'); }
    public function truncateMeetings() { MeetingRoom::query()->delete(); $this->syncMeetingQuota(); return back()->with('success', 'Berhasil dikosongkan!'); }
}
