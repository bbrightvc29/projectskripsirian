@extends('layouts.admin')

@section('title', 'Monitoring Reservasi')
@section('header_title', 'Monitoring Reservasi Masuk')
@section('header_subtitle', 'Pantau Reservasi dan Kalender ketersediaan secara real-time.')

@push('styles')
<style>
    .custom-scroll::-webkit-scrollbar { width: 6px; height: 8px; }
    .custom-scroll::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
    .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .dark .custom-scroll::-webkit-scrollbar-track { background: #374151; }
    .dark .custom-scroll::-webkit-scrollbar-thumb { background: #4b5563; }
    .badge { padding: 0.25rem 0.6rem; border-radius: 0.375rem; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; display: inline-flex; align-items: center; gap: 0.25rem; }
    .past-day { opacity: 0.25; filter: grayscale(100%); cursor: not-allowed !important; pointer-events: none; background-color: #f3f4f6 !important; border-style: dashed !important; }
    .dark .past-day { background-color: #1f2937 !important; border-color: #374151 !important; }

    .calendar-day-box {
        position: relative;
        cursor: pointer !important;
        z-index: 10;
    }
    .calendar-day-box > * {
        pointer-events: none !important;
    }
</style>
@endpush

@section('content')
<div class="p-4 sm:p-8 fade-in">

    @if(session('success'))
        <div class="bg-green-50 dark:bg-green-900/30 border-l-4 border-green-500 p-4 rounded-r-lg mb-6 shadow-sm flex items-center gap-3 transition-colors">
            <i class="fas fa-check-circle text-green-500 text-lg"></i>
            <p class="text-sm text-green-700 dark:text-green-400 font-bold">{{ session('success') }}</p>
        </div>
    @endif

    <div class="flex flex-wrap gap-2 mb-6 border-b border-gray-200 dark:border-gray-700 pb-4 transition-colors">
        <button class="tab-btn px-5 py-2.5 rounded-lg font-bold text-sm transition flex items-center gap-2 border-b-2 text-red-600 border-red-600 bg-red-50 dark:bg-red-900/30" onclick="openTab(event, 'tab-kalender')">
            <i class="fas fa-calendar-alt"></i> Kalender Ketersediaan
        </button>
        <button class="tab-btn px-5 py-2.5 rounded-lg font-bold text-sm transition flex items-center gap-2 border-b-2 border-transparent text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800" onclick="openTab(event, 'tab-kamar')">
            <i class="fas fa-bed"></i> Kamar
        </button>
        <button class="tab-btn px-5 py-2.5 rounded-lg font-bold text-sm transition flex items-center gap-2 border-b-2 border-transparent text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800" onclick="openTab(event, 'tab-meja')">
            <i class="fas fa-utensils"></i> Meja Restoran
        </button>
        <button class="tab-btn px-5 py-2.5 rounded-lg font-bold text-sm transition flex items-center gap-2 border-b-2 border-transparent text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800" onclick="openTab(event, 'tab-meeting')">
            <i class="fas fa-handshake"></i> Ruang Meeting
        </button>
        <button class="tab-btn px-5 py-2.5 rounded-lg font-bold text-sm transition flex items-center gap-2 border-b-2 border-transparent text-gray-400 dark:text-gray-500 hover:text-red-600 dark:hover:text-red-500 ml-auto" onclick="openTab(event, 'tab-batal')">
            <i class="fas fa-history"></i> Riwayat Pembatalan
        </button>
    </div>

    <div id="tab-kalender" class="tab-content block">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden mb-6 transition-colors">
            <div class="bg-gray-900 dark:bg-black p-5 flex flex-col sm:flex-row justify-between items-center text-white gap-4 border-b dark:border-gray-800">
                <a href="{{ $prevMonthUrl }}" class="bg-gray-800 dark:bg-gray-900 hover:bg-red-600 dark:hover:bg-red-700 px-5 py-2.5 rounded-xl text-sm font-bold transition border border-gray-700 w-full sm:w-auto text-center shadow-sm">
                    <i class="fas fa-chevron-left mr-2"></i> Sebelumnya
                </a>
                <h3 class="font-black text-xl uppercase tracking-widest text-center text-gray-100">
                    {{ $currentMonthName }} {{ $year }}
                </h3>
                <a href="{{ $nextMonthUrl }}" class="bg-gray-800 dark:bg-gray-900 hover:bg-red-600 dark:hover:bg-red-700 px-5 py-2.5 rounded-xl text-sm font-bold transition border border-gray-700 w-full sm:w-auto text-center shadow-sm">
                    Berikutnya <i class="fas fa-chevron-right ml-2"></i>
                </a>
            </div>
            <div class="p-4 sm:p-6 bg-gray-50 dark:bg-gray-900 transition-colors">
                <div class="grid grid-cols-7 gap-2 sm:gap-4 mb-3">
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                        <div class="text-center font-black text-gray-400 dark:text-gray-500 uppercase text-[10px] tracking-widest">{{ $hari }}</div>
                    @endforeach
                </div>
                <div class="grid grid-cols-7 gap-2 sm:gap-4">
                    @for($i = 1; $i < $firstDayOfWeek; $i++)
                        <div class="bg-transparent border-transparent h-20 sm:h-28"></div>
                    @endfor
                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $fullDate = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-" . str_pad($day, 2, '0', STR_PAD_LEFT);
                            $isPast = ($fullDate < date('Y-m-d'));
                            $isToday = ($fullDate == date('Y-m-d'));
                            $stokKamar = $calendarData[$day]['kamar'];
                            $stokMeja = $calendarData[$day]['meja'];
                            $stokMeeting = $calendarData[$day]['meeting'];
                        @endphp
                        <div onclick="showDetails('{{ $fullDate }}', '{{ $day }}')"
                             class="calendar-day-box bg-white dark:bg-gray-800 border-2 {{ $isToday ? 'border-red-500 ring-4 ring-red-50 dark:ring-red-900/30 z-20' : 'border-gray-100 dark:border-gray-700 z-10' }} {{ $isPast ? 'past-day' : 'hover:border-red-400 dark:hover:border-red-500 hover:shadow-lg transform hover:-translate-y-1' }} rounded-2xl p-2 sm:p-4 flex flex-col h-24 sm:h-28 transition-all group relative overflow-hidden">
                            <div class="text-right mb-1">
                                <span class="{{ $isToday ? 'text-red-600 dark:text-red-500' : 'text-gray-300 dark:text-gray-600 group-hover:text-red-500 dark:group-hover:text-red-400' }} font-black text-lg sm:text-xl transition-colors">{{ $day }}</span>
                            </div>
                            <div class="space-y-1 mt-auto">
                                <div class="flex justify-between items-center text-[9px] sm:text-[10px] font-black px-1.5 sm:px-2 py-0.5 rounded-md {{ $stokKamar == 0 ? 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400' : 'bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-400' }}">
                                    <span>K</span><span>{{ $stokKamar }}</span>
                                </div>
                                <div class="flex justify-between items-center text-[9px] sm:text-[10px] font-black px-1.5 sm:px-2 py-0.5 rounded-md {{ $stokMeja == 0 ? 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400' : 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400' }}">
                                    <span>M</span><span>{{ $stokMeja }}</span>
                                </div>
                                <div class="flex justify-between items-center text-[9px] sm:text-[10px] font-black px-1.5 sm:px-2 py-0.5 rounded-md {{ $stokMeeting == 0 ? 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400' : 'bg-purple-50 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400' }}">
                                    <span>MT</span><span>{{ $stokMeeting }}</span>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>

    @php
        function groupReservations($reservationsCollection) {
            $grouped = [];
            foreach($reservationsCollection as $res) {
                $detailName = 'N/A';
                if($res->reservation_type == 'kamar') {
                    $item = \App\Models\Room::find($res->item_id);
                    $detailName = $item ? $item->room_type : 'Kamar Terhapus';
                } elseif($res->reservation_type == 'meja_restoran') {
                    $detailName = 'Meja Restoran';
                } elseif($res->reservation_type == 'ruang_meeting') {
                    $item = \App\Models\MeetingRoom::find($res->item_id);
                    $detailName = $item ? $item->room_name : 'Ruang Terhapus';
                }

                $noteText = $res->note ? $res->note : '';
                $orderTime = $res->created_at->format('Y-m-d H:i');
                $key = $res->user_id . '|' . $detailName . '|' . $res->start_time . '|' . $noteText . '|' . $orderTime;

                if(!isset($grouped[$key])) {
                    $grouped[$key] = [
                        'first_id' => $res->id,
                        'user_name' => $res->user->name ?? 'Guest',
                        'note' => $res->note,
                        'detail' => $detailName,
                        'start_time' => $res->start_time,
                        'end_time' => $res->end_time,
                        'status' => $res->status,
                        'count' => 0,
                        'all_ids' => []
                    ];
                }

                $grouped[$key]['count']++;
                $grouped[$key]['all_ids'][] = $res->id;
            }
            return $grouped;
        }

        $groupedKamar = groupReservations($kamar->where('status', 'pending'));
        $groupedMeja = groupReservations($meja->where('status', 'pending'));
        $groupedMeeting = groupReservations($meeting->where('status', 'pending'));
    @endphp

    <div id="tab-kamar" class="tab-content hidden">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white"><i class="fas fa-bed text-red-600 dark:text-red-500 mr-2"></i>Reservasi Masuk</h3>
            <div class="flex gap-2">
                <form action="{{ route('admin.reservations.acceptAll', 'kamar') }}" method="POST" onsubmit="return confirm('Setujui semua reservasi kamar?')"> @csrf
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-xl text-xs font-black hover:bg-green-700 transition flex items-center gap-2"><i class="fas fa-check-double"></i> KONFIRMASI SEMUA</button>
                </form>
                <form action="{{ route('admin.reservations.rejectAll', 'kamar') }}" method="POST" onsubmit="return confirm('Tolak semua reservasi kamar?')"> @csrf
                    <button type="submit" class="bg-white dark:bg-gray-800 text-red-600 dark:text-red-500 border border-red-200 dark:border-red-900 px-4 py-2 rounded-xl text-xs font-black hover:bg-red-600 hover:text-white dark:hover:bg-red-600 dark:hover:text-white transition flex items-center gap-2"><i class="fas fa-ban"></i> TOLAK SEMUA</button>
                </form>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-colors">
            <div class="p-0 overflow-x-auto custom-scroll">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-gray-50 dark:bg-gray-900 text-gray-400 dark:text-gray-500 text-[10px] uppercase font-black tracking-widest border-b border-gray-100 dark:border-gray-700">
                        <tr><th class="px-8 py-5">Nama Tamu</th><th class="px-8 py-5">Tipe Kamar</th><th class="px-8 py-5 text-center">Jumlah</th><th class="px-8 py-5">Tanggal</th><th class="px-8 py-5 text-center">Konfirmasi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                        @forelse($groupedKamar as $group)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition align-top">
                            <td class="px-8 py-5">
                                <div class="font-bold text-gray-900 dark:text-white">{{ $group['user_name'] }}</div>
                                @if($group['note'])
                                    <div class="mt-2 text-xs text-gray-600 dark:text-gray-300 bg-yellow-50 dark:bg-yellow-900/20 p-2.5 rounded-lg border border-yellow-200 dark:border-yellow-800/50 inline-block w-full max-w-[200px] whitespace-normal leading-snug">
                                        <i class="fas fa-comment-dots text-yellow-500 dark:text-yellow-400 mr-1"></i> "{{ $group['note'] }}"
                                    </div>
                                @endif
                            </td>
                            <td class="px-8 py-5"><span class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-black px-3 py-1 rounded-lg text-xs">{{ $group['detail'] }}</span></td>
                            <td class="px-8 py-5 text-center font-black text-lg text-gray-900 dark:text-white">{{ $group['count'] }} <span class="text-[10px] text-gray-400 uppercase tracking-widest font-bold">Kamar</span></td>
                            <td class="px-8 py-5 text-xs font-bold text-gray-500 dark:text-gray-400">{{ date('d M y', strtotime($group['start_time'])) }} - {{ date('d M y', strtotime($group['end_time'])) }}</td>
                            <td class="px-8 py-5 text-center">
                                <div class="flex justify-center gap-2">
                                    <form action="{{ route('admin.reservations.status', ['id' => $group['first_id'], 'status' => 'confirmed']) }}" method="POST">
                                        @csrf @method('PATCH')
                                        @foreach($group['all_ids'] as $id) <input type="hidden" name="mass_ids[]" value="{{ $id }}"> @endforeach
                                        <button type="submit" class="bg-green-50 text-green-600 hover:bg-green-600 hover:text-white px-3 py-1.5 rounded-lg text-[10px] font-bold transition uppercase">Terima</button>
                                    </form>
                                    <form action="{{ route('admin.reservations.status', ['id' => $group['first_id'], 'status' => 'rejected']) }}" method="POST" onsubmit="return confirm('Tolak reservasi ini?')">
                                        @csrf @method('PATCH')
                                        @foreach($group['all_ids'] as $id) <input type="hidden" name="mass_ids[]" value="{{ $id }}"> @endforeach
                                        <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-3 py-1.5 rounded-lg text-[10px] font-bold transition uppercase">Tolak</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty <tr><td colspan="5" class="px-8 py-20 text-center text-gray-400 dark:text-gray-500 italic font-bold uppercase tracking-widest">Tidak ada Reservasi</td></tr> @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="tab-meja" class="tab-content hidden">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white"><i class="fas fa-utensils text-orange-500 dark:text-orange-400 mr-2"></i>Reservasi Masuk</h3>
            <div class="flex gap-2">
                <form action="{{ route('admin.reservations.acceptAll', 'meja_restoran') }}" method="POST" onsubmit="return confirm('Setujui semua reservasi meja?')"> @csrf
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-xl text-xs font-black hover:bg-green-700 transition flex items-center gap-2"><i class="fas fa-check-double"></i> KONFIRMASI SEMUA</button>
                </form>
                <form action="{{ route('admin.reservations.rejectAll', 'meja_restoran') }}" method="POST" onsubmit="return confirm('Tolak semua reservasi meja?')"> @csrf
                    <button type="submit" class="bg-white dark:bg-gray-800 text-red-600 dark:text-red-500 border border-red-200 dark:border-red-900 px-4 py-2 rounded-xl text-xs font-black hover:bg-red-600 hover:text-white dark:hover:bg-red-600 dark:hover:text-white transition flex items-center gap-2"><i class="fas fa-ban"></i> TOLAK SEMUA</button>
                </form>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-colors">
            <div class="p-0 overflow-x-auto custom-scroll">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-gray-50 dark:bg-gray-900 text-gray-400 dark:text-gray-500 text-[10px] uppercase font-black tracking-widest border-b border-gray-100 dark:border-gray-700">
                        <tr><th class="px-8 py-5">Nama Tamu</th><th class="px-8 py-5">Detail Meja</th><th class="px-8 py-5 text-center">Jumlah</th><th class="px-8 py-5">Tanggal</th><th class="px-8 py-5 text-center">Konfirmasi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                        @forelse($groupedMeja as $group)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition align-top">
                            <td class="px-8 py-5">
                                <div class="font-bold text-gray-900 dark:text-white">{{ $group['user_name'] }}</div>
                                @if($group['note'])
                                    <div class="mt-2 text-xs text-gray-600 dark:text-gray-300 bg-yellow-50 dark:bg-yellow-900/20 p-2.5 rounded-lg border border-yellow-200 dark:border-yellow-800/50 inline-block w-full max-w-[200px] whitespace-normal leading-snug">
                                        <i class="fas fa-comment-dots text-yellow-500 dark:text-yellow-400 mr-1"></i> "{{ $group['note'] }}"
                                    </div>
                                @endif
                            </td>
                            <td class="px-8 py-5"><span class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-black px-3 py-1 rounded-lg text-xs">{{ $group['detail'] }}</span></td>
                            <td class="px-8 py-5 text-center font-black text-lg text-gray-900 dark:text-white">{{ $group['count'] }} <span class="text-[10px] text-gray-400 uppercase tracking-widest font-bold">Meja</span></td>
                            <td class="px-8 py-5 font-semibold text-gray-700 dark:text-gray-400">{{ date('d M Y, H:i', strtotime($group['start_time'])) }} WIB</td>
                            <td class="px-8 py-5 text-center">
                                <div class="flex justify-center gap-2">
                                    <form action="{{ route('admin.reservations.status', ['id' => $group['first_id'], 'status' => 'confirmed']) }}" method="POST">
                                        @csrf @method('PATCH')
                                        @foreach($group['all_ids'] as $id) <input type="hidden" name="mass_ids[]" value="{{ $id }}"> @endforeach
                                        <button type="submit" class="bg-green-50 text-green-600 hover:bg-green-600 hover:text-white px-3 py-1.5 rounded-lg text-[10px] font-bold transition uppercase">Terima</button>
                                    </form>
                                    <form action="{{ route('admin.reservations.status', ['id' => $group['first_id'], 'status' => 'rejected']) }}" method="POST" onsubmit="return confirm('Tolak reservasi ini?')">
                                        @csrf @method('PATCH')
                                        @foreach($group['all_ids'] as $id) <input type="hidden" name="mass_ids[]" value="{{ $id }}"> @endforeach
                                        <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-3 py-1.5 rounded-lg text-[10px] font-bold transition uppercase">Tolak</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty <tr><td colspan="5" class="px-8 py-20 text-center text-gray-400 dark:text-gray-500 italic font-bold uppercase tracking-widest">Tidak ada Reservasi</td></tr> @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="tab-meeting" class="tab-content hidden">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white"><i class="fas fa-handshake text-blue-600 dark:text-blue-500 mr-2"></i>Reservasi Masuk</h3>
            <div class="flex gap-2">
                <form action="{{ route('admin.reservations.acceptAll', 'ruang_meeting') }}" method="POST" onsubmit="return confirm('Setujui semua reservasi ruang meeting?')"> @csrf
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-xl text-xs font-black hover:bg-green-700 transition flex items-center gap-2"><i class="fas fa-check-double"></i> KONFIRMASI SEMUA</button>
                </form>
                <form action="{{ route('admin.reservations.rejectAll', 'ruang_meeting') }}" method="POST" onsubmit="return confirm('Tolak semua reservasi ruang meeting?')"> @csrf
                    <button type="submit" class="bg-white dark:bg-gray-800 text-red-600 dark:text-red-500 border border-red-200 dark:border-red-900 px-4 py-2 rounded-xl text-xs font-black hover:bg-red-600 hover:text-white dark:hover:bg-red-600 dark:hover:text-white transition flex items-center gap-2"><i class="fas fa-ban"></i> TOLAK SEMUA</button>
                </form>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-colors">
            <div class="p-0 overflow-x-auto custom-scroll">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-gray-50 dark:bg-gray-900 text-gray-400 dark:text-gray-500 text-[10px] uppercase font-black tracking-widest border-b border-gray-100 dark:border-gray-700">
                        <tr><th class="px-8 py-5">Nama Tamu</th><th class="px-8 py-5">Detail Ruangan</th><th class="px-8 py-5 text-center">Jumlah</th><th class="px-8 py-5">Tanggal</th><th class="px-8 py-5 text-center">Konfirmasi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                        @forelse($groupedMeeting as $group)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition align-top">
                            <td class="px-8 py-5">
                                <div class="font-bold text-gray-900 dark:text-white">{{ $group['user_name'] }}</div>
                                @if($group['note'])
                                    <div class="mt-2 text-xs text-gray-600 dark:text-gray-300 bg-yellow-50 dark:bg-yellow-900/20 p-2.5 rounded-lg border border-yellow-200 dark:border-yellow-800/50 inline-block w-full max-w-[200px] whitespace-normal leading-snug">
                                        <i class="fas fa-comment-dots text-yellow-500 dark:text-yellow-400 mr-1"></i> "{{ $group['note'] }}"
                                    </div>
                                @endif
                            </td>
                            <td class="px-8 py-5"><span class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-black px-3 py-1 rounded-lg text-xs">{{ $group['detail'] }}</span></td>
                            <td class="px-8 py-5 text-center font-black text-lg text-gray-900 dark:text-white">{{ $group['count'] }} <span class="text-[10px] text-gray-400 uppercase tracking-widest font-bold">Ruang</span></td>
                            <td class="px-8 py-5 text-xs font-bold text-gray-500 dark:text-gray-400">{{ date('d/m/y H:i', strtotime($group['start_time'])) }} - {{ date('d/m/y H:i', strtotime($group['end_time'])) }}</td>
                            <td class="px-8 py-5 text-center">
                                <div class="flex justify-center gap-2">
                                    <form action="{{ route('admin.reservations.status', ['id' => $group['first_id'], 'status' => 'confirmed']) }}" method="POST">
                                        @csrf @method('PATCH')
                                        @foreach($group['all_ids'] as $id) <input type="hidden" name="mass_ids[]" value="{{ $id }}"> @endforeach
                                        <button type="submit" class="bg-green-50 text-green-600 hover:bg-green-600 hover:text-white px-3 py-1.5 rounded-lg text-[10px] font-bold transition uppercase">Terima</button>
                                    </form>
                                    <form action="{{ route('admin.reservations.status', ['id' => $group['first_id'], 'status' => 'rejected']) }}" method="POST" onsubmit="return confirm('Tolak reservasi ini?')">
                                        @csrf @method('PATCH')
                                        @foreach($group['all_ids'] as $id) <input type="hidden" name="mass_ids[]" value="{{ $id }}"> @endforeach
                                        <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-3 py-1.5 rounded-lg text-[10px] font-bold transition uppercase">Tolak</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty <tr><td colspan="5" class="px-8 py-20 text-center text-gray-400 dark:text-gray-500 italic font-bold uppercase tracking-widest">Tidak ada Reservasi</td></tr> @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

        <div id="tab-batal" class="tab-content hidden">
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-colors">
                 <div class="p-6 sm:p-8 border-b border-gray-50 dark:border-gray-700 flex items-center gap-4 bg-gray-50/50 dark:bg-gray-900/50">
                    <div class="w-12 h-12 rounded-2xl bg-red-50 dark:bg-red-900/30 flex items-center justify-center text-red-500 border border-red-100 dark:border-red-800/50 shadow-inner"><i class="fas fa-history text-xl"></i></div>
                    <div><h3 class="font-black text-gray-900 dark:text-white">Riwayat Pembatalan</h3><p class="text-xs text-gray-400 dark:text-gray-500 uppercase font-bold tracking-widest mt-0.5">Arsip Data Cancel</p></div>
                 </div>
                 <div class="p-0 overflow-x-auto custom-scroll">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-white dark:bg-gray-800 text-gray-400 dark:text-gray-500 text-[10px] uppercase font-black tracking-widest border-b border-gray-100 dark:border-gray-700">
                            <tr>
                                <th class="px-8 py-5">Nama Tamu</th>
                                <th class="px-8 py-5">Jenis Reservasi</th>
                                <th class="px-8 py-5 text-center">Status</th>
                                <th class="px-8 py-5">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                            @forelse($riwayatBatal as $res)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition align-top">
                                <td class="px-8 py-5">
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $res->user->name ?? 'Guest' }}</div>
                                    @if($res->note)
                                        <div class="mt-2 text-[10px] text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-900 p-2 rounded border border-gray-200 dark:border-gray-700 inline-block w-full max-w-[200px] whitespace-normal leading-snug">
                                            <i class="fas fa-comment-dots mr-1"></i> "{{ $res->note }}"
                                        </div>
                                    @endif
                                </td>
                                <td class="px-8 py-5 text-[10px] font-black uppercase text-gray-400 dark:text-gray-500 tracking-tighter">{{ str_replace('_', ' ', $res->reservation_type) }}</td>

                                <td class="px-8 py-5 text-center">
                                    @if($res->status == 'canceled')
                                        <span class="badge bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 dark:border dark:border-red-800/50">Dibatalkan Tamu</span>
                                    @else
                                        <span class="badge bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:border dark:border-gray-600">Ditolak Hotel</span>
                                    @endif
                                </td>
                                <td class="px-8 py-5 text-xs font-bold text-gray-500 dark:text-gray-400">{{ $res->updated_at->timezone('Asia/Jakarta')->format('d M y, H:i') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="px-8 py-20 text-center text-gray-400 dark:text-gray-500 italic">Tidak ada riwayat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                 </div>
            </div>
        </div>

<div id="reservationModal" class="hidden fixed inset-0 z-50 bg-gray-900/90 flex items-center justify-center p-4 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-gray-50 dark:bg-gray-800 rounded-3xl shadow-2xl max-w-6xl w-full overflow-hidden transform scale-95 opacity-0 transition-all duration-300 flex flex-col max-h-[90vh] border border-gray-200 dark:border-gray-700" id="modalContent">

        <div class="bg-[#111827] dark:bg-black px-8 py-6 text-white flex justify-between items-center border-b border-gray-800 dark:border-gray-900 shrink-0">
            <div>
                <p class="text-[10px] uppercase font-bold tracking-[0.3em] text-red-500 mb-1">Detail Reservasi</p>
                <h3 class="font-black text-2xl flex items-center gap-3">
                    <i class="far fa-calendar-alt text-gray-500"></i>
                    <span id="modalDateLabel" class="text-gray-100"></span>
                </h3>
            </div>
            <button onclick="closeModal()" class="bg-gray-800 hover:bg-red-600 text-gray-300 hover:text-white p-3 rounded-xl transition shadow-inner border border-gray-700 hover:border-red-500">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <div class="p-6 sm:p-8 overflow-y-auto bg-gray-50 dark:bg-gray-900 custom-scroll flex-1 space-y-8" id="modalDataList">
            </div>

        <div class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 shrink-0 transition-colors">
            <div class="px-8 py-5 border-b border-gray-100 dark:border-gray-700 flex flex-wrap gap-6 items-center justify-between bg-gray-50/50 dark:bg-gray-900/50">
                <span class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest"><i class="fas fa-chart-pie mr-2 text-gray-400"></i>Reservasi Masuk :</span>
                <div class="flex gap-3 text-sm font-bold">
                    <div class="bg-red-50 text-red-700 dark:bg-red-900/20 dark:text-red-400 px-4 py-2 rounded-xl border border-red-100 dark:border-red-800/50 flex items-center gap-2 shadow-sm">
                        <i class="fas fa-bed opacity-50"></i> Kamar: <span id="calcKamar" class="text-red-900 dark:text-red-300 font-black text-lg">0</span>
                    </div>
                    <div class="bg-orange-50 text-orange-700 dark:bg-orange-900/20 dark:text-orange-400 px-4 py-2 rounded-xl border border-orange-100 dark:border-orange-800/50 flex items-center gap-2 shadow-sm">
                        <i class="fas fa-utensils opacity-50"></i> Meja: <span id="calcMeja" class="text-orange-900 dark:text-orange-300 font-black text-lg">0</span>
                    </div>
                    <div class="bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400 px-4 py-2 rounded-xl border border-blue-100 dark:border-blue-800/50 flex items-center gap-2 shadow-sm">
                        <i class="fas fa-handshake opacity-50"></i> R.Meeting: <span id="calcMeeting" class="text-blue-900 dark:text-blue-300 font-black text-lg">0</span>
                    </div>
                </div>
            </div>

            <div class="px-8 py-6 flex justify-between items-center">
                <div class="text-xs text-gray-400 dark:text-gray-500 font-bold uppercase tracking-widest flex items-center gap-2">
                    <i class="fas fa-layer-group"></i> <span id="modalTotalLabel">Total: 0</span>
                </div>
                <button onclick="closeModal()" class="bg-gray-900 dark:bg-black border dark:border-gray-700 text-white px-8 py-3.5 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-red-600 dark:hover:bg-red-700 transition shadow-lg transform hover:-translate-y-0.5">
                    <i class="fas fa-check-circle mr-1"></i> Selesai
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openTab(evt, tabName) {
        const tabContents = document.querySelectorAll('.tab-content');
        tabContents.forEach(el => { el.classList.remove('block'); el.classList.add('hidden'); });
        const tabBtns = document.querySelectorAll('.tab-btn');
        tabBtns.forEach(btn => { btn.classList.remove('text-red-600', 'border-red-600', 'bg-red-50', 'dark:bg-red-900/30', 'dark:text-red-500'); btn.classList.add('text-gray-500', 'dark:text-gray-400', 'border-transparent', 'hover:bg-gray-100', 'dark:hover:bg-gray-800'); });
        document.getElementById(tabName).classList.remove('hidden');
        document.getElementById(tabName).classList.add('block', 'fade-in');
        evt.currentTarget.classList.remove('text-gray-500', 'dark:text-gray-400', 'border-transparent', 'hover:bg-gray-100', 'dark:hover:bg-gray-800');
        evt.currentTarget.classList.add('text-red-600', 'dark:text-red-500', 'border-red-600', 'bg-red-50', 'dark:bg-red-900/30');
    }

    const allData = @json($allReservations ?? []);

    const roomsMap = @json(\App\Models\Room::all()->keyBy('id'));
    const tablesMap = @json(\App\Models\RestaurantTable::all()->keyBy('id'));
    const meetingsMap = @json(\App\Models\MeetingRoom::all()->keyBy('id'));

    function formatDate(dateString) {
        if(!dateString) return '-';
        const date = new Date(dateString);
        return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: '2-digit', hour: '2-digit', minute: '2-digit' }).replace(/\./g, ':');
    }

    function buildTableHTML(title, icon, theme, list) {
        let rows = '';
        list.forEach(data => {
            let noteHTML = data.note ? `<div class="mt-2 text-[10px] text-gray-600 dark:text-gray-400 bg-yellow-50 dark:bg-yellow-900/10 p-2.5 rounded-lg border border-yellow-200 dark:border-yellow-800/30 whitespace-normal leading-snug"><i class="fas fa-comment-dots text-yellow-500 dark:text-yellow-600 mr-1"></i> "${data.note}"</div>` : '';
            let waLink = data.phone_number
                ? `<a href="https://wa.me/${data.phone_number.replace(/\D/g, '')}" target="_blank" class="mt-1.5 flex items-center gap-1.5 text-[10px] font-bold text-green-600 hover:text-green-500 transition-all">
                    <i class="fab fa-whatsapp text-sm"></i> Chat: ${data.phone_number}
                   </a>`
                : '<span class="text-[9px] text-gray-400 italic mt-1.5 block">No HP tidak tersedia</span>';

            let badgeClass = data.status === 'confirmed'
                ? 'text-green-700 bg-green-100 border-green-200 dark:bg-green-900/30 dark:text-green-400 dark:border-green-700/50'
                : 'text-yellow-700 bg-yellow-100 border-yellow-200 dark:bg-yellow-900/30 dark:text-yellow-400 dark:border-yellow-700/50';

            rows += `
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors align-top">
                    <td class="px-6 py-5">
                        <div class="font-bold text-gray-900 dark:text-white text-base">${data.name}</div>
                        ${waLink}
                        <div class="text-[10px] text-gray-500 dark:text-gray-400 mt-2 flex items-center gap-1 mb-1 font-bold tracking-wider">
                            <i class="far fa-clock"></i> ORDER: ${formatDate(data.createdAt)}
                        </div>
                        ${noteHTML}
                    </td>
                    <td class="px-6 py-5 font-bold text-gray-700 dark:text-gray-300 text-sm">
                        <span class="bg-gray-100 dark:bg-gray-700 px-3 py-1.5 rounded-lg border border-gray-200 dark:border-gray-600">${data.detail}</span>
                    </td>
                    <td class="px-6 py-5 text-xs">
                        <span class="text-green-600 dark:text-green-400 font-bold bg-green-50 dark:bg-green-900/20 px-2 py-1 rounded inline-block w-full mb-1"><i class="fas fa-sign-in-alt w-3"></i> ${formatDate(data.start)}</span><br>
                        <span class="text-red-600 dark:text-red-400 font-bold bg-red-50 dark:bg-red-900/20 px-2 py-1 rounded inline-block w-full"><i class="fas fa-sign-out-alt w-3"></i> ${formatDate(data.end)}</span>
                    </td>
                    <td class="px-6 py-5 text-center font-black text-gray-900 dark:text-white text-xl">${data.count}</td>
                    <td class="px-6 py-5 text-center">
                        <span class="text-[9px] font-bold px-3 py-1.5 rounded-xl border ${badgeClass} uppercase tracking-widest shadow-sm">${data.status}</span>
                    </td>
                </tr>
            `;
        });

        const totalUnit = list.reduce((sum, item) => sum + item.count, 0);
        document.getElementById('modalTotalLabel').innerText = `Total Reservasi: ${totalUnit}`;

        return `
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors mb-8">
                <div class="${theme.bg} px-6 py-5 border-b ${theme.border} flex items-center gap-4">
                    <div class="w-10 h-10 rounded-2xl bg-white dark:bg-gray-900 shadow-sm border ${theme.border} flex items-center justify-center ${theme.iconColor} text-lg"><i class="fas ${icon}"></i></div>
                    <h4 class="font-black ${theme.text} text-base uppercase tracking-widest">${title}</h4>
                    <span class="ml-auto bg-white dark:bg-gray-900 ${theme.text} text-xs font-black px-4 py-2 rounded-xl shadow-sm border ${theme.border}">${totalUnit} Fasilitas Terpesan</span>
                </div>
                <div class="overflow-x-auto custom-scroll">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-gray-50 dark:bg-gray-900/50 text-[10px] uppercase font-black tracking-widest text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700">
                            <tr>
                                <th class="px-6 py-4">Tamu / Kontak</th>
                                <th class="px-6 py-4">Detail</th>
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4 text-center">Jumlah</th>
                                <th class="px-6 py-4 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">${rows}</tbody>
                    </table>
                </div>
            </div>
        `;
    }

    function showDetails(dateStr, dayNum) {
        const modal = document.getElementById('reservationModal');
        const content = document.getElementById('modalContent');
        const listContainer = document.getElementById('modalDataList');
        const dateLabel = document.getElementById('modalDateLabel');

        dateLabel.innerText = dayNum + ' {{ $currentMonthName }} {{ $year }}';
        listContainer.innerHTML = '<div class="text-center py-10"><i class="fas fa-circle-notch fa-spin text-3xl text-red-500"></i></div>';

        const filtered = allData.filter(res => {
        const start = res.start_time.split(' ')[0];
        const end = res.end_time ? res.end_time.split(' ')[0] : start;
        const isWithinDate = (dateStr >= start && dateStr < end);
        const isSingleDay = (start === end && dateStr === start);

        const isActive = (res.status === 'pending' || res.status === 'confirmed');

        return (isWithinDate || isSingleDay) && isActive;
    });

        if (filtered.length > 0) {
            let totalKamar = 0, totalMeja = 0, totalMeeting = 0;
            const grouped = {};

            filtered.forEach(res => {
                if(res.reservation_type === 'kamar') totalKamar++;
                else if(res.reservation_type === 'meja_restoran') totalMeja++;
                else if(res.reservation_type === 'ruang_meeting') totalMeeting++;

                let detailName = 'N/A';
                if (res.reservation_type === 'kamar' && roomsMap[res.item_id]) detailName = roomsMap[res.item_id].room_type;
                else if (res.reservation_type === 'meja_restoran') detailName = 'Meja Restoran';
                else if (res.reservation_type === 'ruang_meeting' && meetingsMap[res.item_id]) detailName = meetingsMap[res.item_id].room_name;

                const key = `${res.user.name}-${res.reservation_type}-${detailName}-${res.start_time}-${res.status}`;

                if (!grouped[key]) {
                    grouped[key] = {
                        name: res.user.name,
                        phone_number: res.user.phone_number,
                        type: res.reservation_type,
                        detail: detailName,
                        start: res.start_time,
                        end: res.end_time || res.start_time,
                        createdAt: res.created_at,
                        note: res.note,
                        count: 0,
                        status: res.status
                    };
                }
                grouped[key].count++;
            });

            document.getElementById('calcKamar').innerText = totalKamar;
            document.getElementById('calcMeja').innerText = totalMeja;
            document.getElementById('calcMeeting').innerText = totalMeeting;

            const summaryArray = Object.values(grouped);
            const kamarList = summaryArray.filter(d => d.type === 'kamar');
            const mejaList = summaryArray.filter(d => d.type === 'meja_restoran');
            const meetingList = summaryArray.filter(d => d.type === 'ruang_meeting');

            let finalHTML = '';
            if(kamarList.length > 0) finalHTML += buildTableHTML('Kamar Hotel', 'fa-bed', {bg: 'bg-red-50 dark:bg-red-900/20', text: 'text-red-800 dark:text-red-400', border: 'border-red-200 dark:border-red-800/50', iconColor: 'text-red-600'}, kamarList);
            if(mejaList.length > 0) finalHTML += buildTableHTML('Meja Restoran', 'fa-utensils', {bg: 'bg-orange-50 dark:bg-orange-900/20', text: 'text-orange-800 dark:text-orange-400', border: 'border-orange-200 dark:border-orange-800/50', iconColor: 'text-orange-600'}, mejaList);
            if(meetingList.length > 0) finalHTML += buildTableHTML('Ruang Meeting', 'fa-handshake', {bg: 'bg-blue-50 dark:bg-blue-900/20', text: 'text-blue-800 dark:text-blue-400', border: 'border-blue-200 dark:border-blue-800/50', iconColor: 'text-blue-600'}, meetingList);

            listContainer.innerHTML = finalHTML;
            modal.classList.remove('hidden');
            setTimeout(() => { content.classList.remove('scale-95', 'opacity-0'); content.classList.add('scale-100', 'opacity-100'); }, 10);
        } else {
            listContainer.innerHTML = `
                <div class="py-20 text-center flex flex-col items-center">
                    <div class="w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4 text-gray-400">
                        <i class="fas fa-calendar-times text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-xl text-gray-600 dark:text-gray-300">Belum ada Reservasi</h3>
                </div>`;
            modal.classList.remove('hidden');
            setTimeout(() => { content.classList.remove('scale-95', 'opacity-0'); content.classList.add('scale-100', 'opacity-100'); }, 10);
        }
    }

    function closeModal() {
        const modal = document.getElementById('reservationModal');
        const content = document.getElementById('modalContent');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { modal.classList.add('hidden'); }, 300);
    }
</script>
@endpush
