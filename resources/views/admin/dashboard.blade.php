@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header_title', 'Dashboard Admin')

@push('styles')
<style>
    .stat-card { transition: all 0.3s ease; border-bottom: 4px solid transparent; }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-bottom-color: #ef4444; }
    .dark .stat-card:hover { box-shadow: 0 10px 25px rgba(0,0,0,0.4); border-bottom-color: #f87171; }
    .live-update-anim { transition: transform 0.3s ease, color 0.3s ease; display: inline-block; }
    .progress-bg { background-color: #f1f5f9; }
    .dark .progress-bg { background-color: #334155; }
</style>
@endpush

@section('content')
<div class="p-6 sm:p-10 fade-in max-w-7xl 2xl:max-w-[90%] mx-auto w-full transition-colors">

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
        <div class="stat-card bg-white dark:bg-gray-800 rounded-[2rem] shadow-sm p-8 border border-gray-100 dark:border-gray-700">
            <div class="flex justify-between items-start mb-6">
                <div class="w-14 h-14 bg-yellow-50 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400 rounded-2xl flex items-center justify-center text-2xl shadow-inner border border-yellow-100 dark:border-yellow-800/50"><i class="fas fa-clock"></i></div>
                <span class="bg-yellow-100 dark:bg-yellow-900/50 text-yellow-700 dark:text-yellow-400 text-[10px] font-bold px-3 py-1.5 rounded-xl uppercase tracking-widest border border-yellow-200">Konfirmasi</span>
            </div>
            <h3 id="antrean-count" class="text-4xl font-black text-gray-800 dark:text-white mb-2 live-update-anim">{{ $antreanMasuk ?? 0 }}</h3>
            <p class="text-sm font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest">Reservasi Masuk</p>
        </div>

        <div class="stat-card bg-white dark:bg-gray-800 rounded-[2rem] shadow-sm p-8 border border-gray-100 dark:border-gray-700">
            <div class="flex justify-between items-start mb-6">
                <div class="w-14 h-14 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 rounded-2xl flex items-center justify-center text-2xl shadow-inner border border-red-100 dark:border-red-900/50"><i class="fas fa-bed"></i></div>
                <span class="bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-400 text-[10px] font-bold px-3 py-1.5 rounded-xl border border-red-200">Kamar</span>
            </div>
            <h3 id="total-rooms-count" class="text-4xl font-black text-gray-800 dark:text-white counter mb-2" data-target="{{ $totalRooms ?? 0 }}">0</h3>
            <p class="text-sm font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest">Kamar</p>
        </div>

        <div class="stat-card bg-white dark:bg-gray-800 rounded-[2rem] shadow-sm p-8 border border-gray-100 dark:border-gray-700">
            <div class="flex justify-between items-start mb-6">
                <div class="w-14 h-14 bg-orange-50 dark:bg-orange-900/20 text-orange-500 dark:text-orange-400 rounded-2xl flex items-center justify-center text-2xl shadow-inner border border-orange-100 dark:border-orange-900/50"><i class="fas fa-utensils"></i></div>
                <span class="bg-orange-100 dark:bg-orange-900/50 text-orange-700 dark:text-orange-400 text-[10px] font-bold px-3 py-1.5 rounded-xl border border-orange-200">Meja Restoran</span>
            </div>
            <h3 class="text-4xl font-black text-gray-800 dark:text-white counter mb-2" data-target="{{ $totalTables ?? 0 }}">0</h3>
            <p class="text-sm font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest">Meja</p>
        </div>

        <div class="stat-card bg-white dark:bg-gray-800 rounded-[2rem] shadow-sm p-8 border border-gray-100 dark:border-gray-700">
            <div class="flex justify-between items-start mb-6">
                <div class="w-14 h-14 bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 rounded-2xl flex items-center justify-center text-2xl shadow-inner border border-blue-100 dark:border-blue-900/50"><i class="fas fa-handshake"></i></div>
                <span class="bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-400 text-[10px] font-bold px-3 py-1.5 rounded-xl border border-blue-200">Ruang Meeting</span>
            </div>
            <h3 class="text-4xl font-black text-gray-800 dark:text-white counter mb-2" data-target="{{ $totalMeetings ?? 0 }}">0</h3>
            <p class="text-sm font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest">Ruangan</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
        <div class="lg:col-span-1 space-y-8">
            <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-md border border-gray-100 dark:border-gray-700 p-8">
                <h3 class="font-bold text-gray-800 dark:text-white text-lg mb-6 border-b border-gray-100 dark:border-gray-700 pb-4 flex items-center gap-3">
                    <i class="fas fa-chart-line text-red-600"></i> Detail Fasilitas
                </h3>

                <div class="space-y-6" id="live-stok-container">
                    @php
                        $hariIni = date('Y-m-d');
                        $tipeKamars = ['Superior', 'Deluxe', 'Junior Suite'];
                    @endphp

                    @foreach($tipeKamars as $tk)
                        @php
                            $roomCount = \App\Models\Room::where('room_type', $tk)->count();
                            $stokData = \App\Models\RoomStock::where('date', $hariIni)->where('room_type', $tk)->first();
                            $quotaTotal = $stokData ? $stokData->quota : $roomCount;

                            $booked = \App\Models\Reservation::where('reservation_type', 'kamar')
                                ->whereIn('status', ['pending', 'confirmed'])
                                ->whereDate('start_time', '<=', $hariIni)->whereDate('end_time', '>=', $hariIni)
                                ->whereIn('item_id', function($q) use ($tk) { $q->select('id')->from('rooms')->where('room_type', $tk); })->count();

                            $sisa = max(0, $quotaTotal - $booked);
                            $perc = $quotaTotal > 0 ? ($sisa / $quotaTotal) * 100 : 0;
                        @endphp

                        <div class="p-5 rounded-2xl bg-gray-50 dark:bg-gray-900/50 border border-gray-100 dark:border-gray-700">
                            <div class="flex justify-between items-center mb-3">
                                <div>
                                    <span class="text-[10px] font-black text-red-600 uppercase tracking-[0.2em]">{{ $tk }}</span>
                                    <p class="text-xl font-black text-gray-800 dark:text-white mt-1">{{ $sisa }} <span class="text-xs font-medium text-gray-400 uppercase ml-1">Unit Sisa</span></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-black text-green-500">{{ round($perc) }}%</p>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase">Tersedia</span>
                                </div>
                            </div>
                            <div class="w-full h-2 progress-bg rounded-full overflow-hidden">
                                <div class="h-full bg-red-600 transition-all duration-1000" style="width: {{ $perc }}%"></div>
                            </div>
                        </div>
                    @endforeach

                    <div class="p-5 rounded-2xl bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800/50">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em]">Ruang Meeting</span>
                                <p class="text-xl font-black text-gray-800 dark:text-white mt-1">{{ $totalMeetings ?? 0 }} <span class="text-xs font-medium text-gray-400 uppercase ml-1">Tersedia</span></p>
                            </div>
                            <div class="bg-white dark:bg-gray-800 p-2.5 rounded-xl shadow-sm border border-blue-100 dark:border-gray-700">
                                <i class="fas fa-handshake text-blue-600"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-5 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <span class="text-[10px] font-bold text-gray-400 uppercase">Manajemen Kamar</span>
                    <a href="{{ route('admin.rooms.index') }}" class="text-xs font-black text-red-600 hover:underline">LIHAT SEMUA <i class="fas fa-arrow-right ml-1"></i></a>
                </div>
            </div>
        </div>



        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-md border border-gray-100 dark:border-gray-700 overflow-hidden flex flex-col h-full">
                <div class="p-8 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center bg-gray-50 dark:bg-gray-900/50">
                    <h3 class="font-black text-xl text-gray-800 dark:text-white flex items-center gap-3">
                        <div class="bg-red-100 dark:bg-red-900/30 w-10 h-10 rounded-xl flex items-center justify-center text-red-600">
                            <i class="fas fa-concierge-bell animate-pulse"></i>
                        </div>
                        Reservasi Terbaru
                    </h3>
                </div>

                <div class="overflow-x-auto p-6" id="recent-reservations-container">
                    <table class="w-full text-left text-sm">
                        <thead class="text-gray-400 text-[10px] uppercase font-black tracking-widest border-b border-gray-100 dark:border-gray-700">
                            <tr>
                                <th class="px-6 py-4">Tamu</th>
                                <th class="px-6 py-4">Check-In</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-center">Konfirmasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                            @forelse($recentReservations as $res)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full bg-red-50 dark:bg-red-900/30 text-red-600 flex items-center justify-center font-black border border-red-100 dark:border-red-800">{{ substr($res->user->name ?? 'G', 0, 1) }}</div>
                                        <div>
                                            <p class="font-bold text-gray-900 dark:text-gray-100">{{ $res->user->name ?? 'Guest' }}</p>
                                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">{{ str_replace('_', ' ', $res->reservation_type) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 font-bold text-gray-600 dark:text-gray-300">
                                    {{ \Carbon\Carbon::parse($res->start_time)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest border {{ $res->status == 'pending' ? 'bg-yellow-50 text-yellow-600 border-yellow-200' : ($res->status == 'canceled' ? 'bg-red-50 text-red-600 border-red-200' : 'bg-green-50 text-green-600 border-green-200') }}">
                                        {{ $res->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <a href="{{ route('admin.monitoring') }}" class="text-red-500 hover:text-red-700 bg-red-50 p-2 rounded-lg transition-all"><i class="fas fa-external-link-alt"></i></a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="px-6 py-24 text-center text-gray-400 italic">Belum ada Reservasi masuk</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success_login'))
<div id="loginSuccessModal" class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm transition-opacity duration-500">
    <div class="bg-[#111827] border border-gray-800 rounded-[2.5rem] p-10 max-w-sm w-full shadow-2xl transform transition-all duration-500 scale-95 opacity-0" id="modalContentLogin">
        <div class="flex flex-col items-center text-center">
            <div class="w-24 h-24 bg-green-500/10 rounded-full flex items-center justify-center border-4 border-green-500 mb-6 shadow-[0_0_20px_rgba(34,197,94,0.3)]">
                <i class="fas fa-check text-4xl text-green-500"></i>
            </div>

            <h3 class="text-3xl font-black text-white uppercase tracking-widest mb-2">Berhasil Login!</h3>
            <p class="text-gray-400 font-medium leading-relaxed">
                {{ session('success_login') }} <br>
            </p>

            <button onclick="closeLoginModal()" class="mt-8 bg-gray-800 hover:bg-green-600 text-white font-black py-3 px-10 rounded-2xl transition-all duration-300 uppercase text-xs tracking-widest shadow-lg transform hover:-translate-y-1">
                Lanjutkan
            </button>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
    const counters = document.querySelectorAll('.counter');
    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target') || 0;
            const count = +counter.innerText;
            const inc = Math.ceil(target / 40) || 1;
            if (count < target) {
                counter.innerText = count + inc > target ? target : count + inc;
                setTimeout(updateCount, 25);
            } else { counter.innerText = target; }
        };
        updateCount();
    });

    @if(session('success_login'))
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('loginSuccessModal');
        const content = document.getElementById('modalContentLogin');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 100);
        setTimeout(() => {
            closeLoginModal();
        }, 4000);
    });

    function closeLoginModal() {
        const modal = document.getElementById('loginSuccessModal');
        const content = document.getElementById('modalContentLogin');

        if (!modal) return;

        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-90', 'opacity-0');

        setTimeout(() => {
            modal.classList.add('hidden');
        }, 500);
    }
    @endif

    function fetchLiveUpdates() {
        fetch('{{ route("admin.dashboard") }}', {
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const liveStok = document.getElementById('live-stok-container');
            const recentRes = document.getElementById('recent-reservations-container');

            if (liveStok && doc.getElementById('live-stok-container')) {
                liveStok.innerHTML = doc.getElementById('live-stok-container').innerHTML;
            }
            if (recentRes && doc.getElementById('recent-reservations-container')) {
                recentRes.innerHTML = doc.getElementById('recent-reservations-container').innerHTML;
            }
        })
        .catch(err => console.warn('Polling updates...'));
    }
    setInterval(fetchLiveUpdates, 30000);
</script>
@endpush
