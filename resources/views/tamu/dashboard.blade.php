@extends('layouts.tamu')

@section('title', 'Dashboard Tamu')
@section('header_title', 'Dashboard Tamu')
@push('styles')
<style>
    .stat-card { transition: all 0.3s ease; border-bottom: 4px solid transparent; }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-bottom-color: #dc2626; }
    .dark .stat-card:hover { border-bottom-color: #f87171; box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
    .blink { animation: blinker 1.5s linear infinite; }
    @keyframes blinker { 50% { opacity: 0; } }
</style>
@endpush

@section('content')
<div class="p-4 sm:p-8 fade-in">
    <div class="bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 dark:border-blue-400 p-4 rounded-r-lg mb-8 shadow-sm flex items-start gap-4 transition-colors">
        <div class="bg-blue-100 dark:bg-blue-800/50 p-2 rounded-full"><i class="fas fa-bell text-blue-500 dark:text-blue-400 text-xl"></i></div>
        <div>
            <h3 class="text-blue-800 dark:text-blue-300 font-bold mb-1">Selamat Datang di Sistem Reservasi BATAM 1 HOTEL</h3>
            <p class="text-blue-600 dark:text-blue-200/80 text-sm">Kamu sedang berada di Dashboard Tamu Website Batam 1 Hotel. Silakan Reservasi Fasilitas sesuai kebutuhan Kamu.</p>
        </div>
    </div>

    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white border-l-4 border-red-600 pl-3 transition-colors">Ketersediaan Saat Ini</h2>
        <span class="bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 text-xs font-bold px-3 py-1 rounded-full transition-colors"><i class="fas fa-sync-alt fa-spin mr-1"></i>Up-to-date</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="stat-card bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 flex items-center justify-between border border-gray-100 dark:border-gray-700 transition-colors">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Kamar</p>
                <h3 id="kamar-count" class="text-4xl font-black dark:text-white counter" data-target="{{ $stokKamar ?? 0 }}">0</h3>
                <p class="text-xs text-green-500 dark:text-green-400 font-bold mt-2 bg-green-50 dark:bg-green-900/30 inline-block px-2 py-1 rounded">Tersedia</p>
            </div>
            <div class="w-16 h-16 bg-red-50 dark:bg-red-900/30 rounded-2xl flex items-center justify-center transition-colors"><i class="fas fa-bed text-3xl text-red-600 dark:text-red-400"></i></div>
        </div>

        <div class="stat-card bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 flex items-center justify-between border border-gray-100 dark:border-gray-700 transition-colors">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Meja Restoran</p>
                <h3 id="meja-count" class="text-4xl font-black dark:text-white counter" data-target="{{ $stokMeja ?? 0 }}">0</h3>
                <p class="text-xs text-green-500 dark:text-green-400 font-bold mt-2 bg-green-50 dark:bg-green-900/30 inline-block px-2 py-1 rounded">Tersedia</p>
            </div>
            <div class="w-16 h-16 bg-orange-50 dark:bg-orange-900/30 rounded-2xl flex items-center justify-center transition-colors"><i class="fas fa-utensils text-3xl text-orange-500 dark:text-orange-400"></i></div>
        </div>

        <div class="stat-card bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 flex items-center justify-between border border-gray-100 dark:border-gray-700 transition-colors">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Ruang Meeting</p>
                <h3 id="meeting-count" class="text-4xl font-black dark:text-white counter" data-target="{{ $stokMeeting ?? 0 }}">0</h3>
                <p class="text-xs text-green-500 dark:text-green-400 font-bold mt-2 bg-green-50 dark:bg-green-900/30 inline-block px-2 py-1 rounded">Tersedia</p>
            </div>
            <div class="w-16 h-16 bg-blue-50 dark:bg-blue-900/30 rounded-2xl flex items-center justify-center transition-colors"><i class="fas fa-handshake text-3xl text-blue-600 dark:text-blue-400"></i></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
        <div class="lg:col-span-1 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border dark:border-gray-700 overflow-hidden flex flex-col transition-colors">
            <div class="bg-red-600 dark:bg-red-700 p-5 text-white text-center"><h3 class="font-bold text-xl">Promo Eksklusif</h3></div>
            <div class="p-6 flex-1 flex flex-col justify-between">
                <h4 class="font-bold dark:text-gray-100 text-lg mb-2">Booking di Website ini!</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Dan dapatkan potongan harga hingga <strong>Rp 20.000 - Rp 50.000</strong> untuk pemesanan via Web.</p>
                <div class="bg-gray-50 dark:bg-gray-900 border border-dashed dark:border-gray-700 p-3 rounded-xl text-center">
                    <span class="text-lg font-black text-red-600 dark:text-red-400">ReservasiWeb</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 border dark:border-gray-700 transition-colors">
            <h3 class="font-bold dark:text-white mb-5 flex items-center text-lg">
                <i class="far fa-clock text-red-600 dark:text-red-400 mr-2.5 text-xl"></i>
                Jam Operasional
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-gray-50 dark:bg-gray-900/50 p-5 rounded-xl border dark:border-gray-700 transition-colors flex flex-col items-center justify-center shadow-inner">
                    <div class="w-12 h-12 rounded-full bg-green-50 dark:bg-green-900/30 flex items-center justify-center mb-3 border border-green-100 dark:border-green-800">
                        <i class="fas fa-key text-green-600 dark:text-green-400 text-xl"></i>
                    </div>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 uppercase font-bold tracking-widest">Check-in</p>
                    <p class="font-black text-xl text-gray-900 dark:text-gray-100 mt-1">14:00 <span class="text-xs font-medium text-gray-500">WIB</span></p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-900/50 p-5 rounded-xl border dark:border-gray-700 transition-colors flex flex-col items-center justify-center shadow-inner">
                    <div class="w-12 h-12 rounded-full bg-red-50 dark:bg-red-900/30 flex items-center justify-center mb-3 border border-red-100 dark:border-red-800">
                        <i class="fas fa-sign-out-alt text-red-600 dark:text-red-400 text-xl"></i>
                    </div>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 uppercase font-bold tracking-widest">Check-out</p>
                    <p class="font-black text-xl text-gray-900 dark:text-gray-100 mt-1">12:00 <span class="text-xs font-medium text-gray-500">WIB</span></p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-900/50 p-5 rounded-xl border dark:border-gray-700 transition-colors flex flex-col items-center justify-center shadow-inner">
                    <div class="w-12 h-12 rounded-full bg-orange-50 dark:bg-orange-900/30 flex items-center justify-center mb-3 border border-orange-100 dark:border-orange-800">
                        <i class="fas fa-utensils text-orange-600 dark:text-orange-400 text-xl"></i>
                    </div>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 uppercase font-bold tracking-widest">Breakfast</p>
                    <p class="font-black text-lg text-gray-900 dark:text-gray-100 mt-1">07:00 - 10:00</p>
                </div>
            </div>
        </div>
    </div>

</div>

@if(session('success_login'))
<div id="loginSuccessModal" class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-black/70 backdrop-blur-md transition-opacity duration-500">
    <div class="bg-[#111827] border border-gray-800 rounded-[2.5rem] p-10 max-w-sm w-full shadow-2xl transform transition-all duration-500 scale-95 opacity-0" id="modalContentLogin">
        <div class="flex flex-col items-center text-center">
            <div class="w-24 h-24 bg-green-500/10 rounded-full flex items-center justify-center border-4 border-green-500 mb-6 shadow-[0_0_30px_rgba(34,197,94,0.4)]">
                <i class="fas fa-check text-4xl text-green-500"></i>
            </div>

            <h3 class="text-3xl font-black text-white uppercase tracking-widest mb-2">Berhasil Login!</h3>
            <p class="text-gray-400 font-medium leading-relaxed">
                {{ session('success_login') }} <br>
                <span class="text-[10px] text-gray-500 uppercase tracking-[0.2em] mt-3 inline-block">Sistem Reservasi Batam 1 Hotel</span>
            </p>

            <button onclick="closeLoginModal()" class="mt-8 w-full bg-gray-800 hover:bg-green-600 text-white font-black py-4 rounded-2xl transition-all duration-300 uppercase text-xs tracking-widest shadow-lg transform hover:-translate-y-1">
                LANJUTKAN
            </button>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
    function animateNumber(obj, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            obj.innerHTML = Math.floor(progress * (end - start) + start);
            if (progress < 1) { window.requestAnimationFrame(step); }
        };
        window.requestAnimationFrame(step);
    }

    function updateValueWithAnimation(id, newValue) {
        const element = document.getElementById(id);
        if (!element) return;
        const oldValue = parseInt(element.innerText);
        if (oldValue !== newValue) {
            animateNumber(element, oldValue, newValue, 1000);
            element.classList.add('text-red-500', 'scale-110');
            setTimeout(() => {
                element.classList.remove('text-red-500', 'scale-110');
            }, 1000);
        }
    }

    async function fetchLiveStock() {
        try {
            const response = await fetch('/api/tamu/get-stock');
            if (response.ok) {
                const data = await response.json();
                if (data.kamar !== undefined) updateValueWithAnimation('kamar-count', data.kamar);
                if (data.meja !== undefined) updateValueWithAnimation('meja-count', data.meja);
                if (data.meeting !== undefined) updateValueWithAnimation('meeting-count', data.meeting);
            }
        } catch (error) {
            console.error('Gagal mengambil data stok live, pastikan route API sudah dibuat di backend.');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const counters = document.querySelectorAll('.counter');
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            animateNumber(counter, 0, target, 1500);
        });
        setInterval(fetchLiveStock, 5000);

        const hour = new Date().getHours();
        const greet = document.getElementById('greetingText');
        if(greet) {
            if (hour < 12) greet.innerText = "Selamat Pagi, semoga harimu menyenangkan!";
            else if (hour < 15) greet.innerText = "Selamat Siang!";
            else if (hour < 18) greet.innerText = "Selamat Sore!";
            else greet.innerText = "Selamat Malam, selamat beristirahat!";
        }

        @if(session('success_login'))
        const modal = document.getElementById('loginSuccessModal');
        const content = document.getElementById('modalContentLogin');

        if (modal) {
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 100);
            setTimeout(() => {
                closeLoginModal();
            }, 5000);
        }
        @endif
    });

    function closeLoginModal() {
        const modal = document.getElementById('loginSuccessModal');
        const content = document.getElementById('modalContentLogin');

        if (content) {
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-90', 'opacity-0');

            setTimeout(() => {
                modal.style.display = 'none';
            }, 500);
        }
    }
</script>
@endpush
