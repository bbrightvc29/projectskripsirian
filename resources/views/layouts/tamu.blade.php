<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Batam 1 Hotel</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { colors: { brand: { primary: '#dc2626', light: '#fef2f2' } } } }
        }
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <style>
        body { font-family: 'Poppins', sans-serif; transition: background-color 0.3s ease; }
        .sidebar { width: 260px; transition: all 0.3s ease; }
        .nav-item {
            display: flex; align-items: center; padding: 12px 20px; color: #4b5563;
            border-radius: 8px; margin-bottom: 5px; transition: all 0.3s ease; font-weight: 500; text-decoration: none;
        }
        .nav-item i { width: 24px; font-size: 1.1rem; margin-right: 10px; }
        .nav-item:hover, .nav-item.active { background-color: #fef2f2; color: #dc2626; }
        .dark .nav-item { color: #9ca3af; }
        .dark .nav-item:hover, .dark .nav-item.active { background-color: #1f2937; color: #f87171; }

        .fade-in { animation: fadeIn 0.8s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .dark ::-webkit-scrollbar-thumb { background: #4b5563; }
    </style>

    @stack('styles')
</head>
<body class="flex h-screen overflow-hidden bg-[#f4f7f6] dark:bg-gray-900 text-gray-800 dark:text-gray-200">

    <aside class="sidebar bg-white dark:bg-gray-900 shadow-xl h-full flex flex-col relative z-20 border-r dark:border-gray-800">
        <div class="pt-12 pb-6 px-6 border-b border-gray-100 dark:border-gray-800 text-center">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-wider"><i class="fas fa-hotel text-red-600 mr-2"></i>BATAM 1</h2>
            <p class="text-xs text-gray-500 mt-1 uppercase tracking-widest">HOTEL</p>
        </div>

        <nav class="flex-1 p-4 overflow-y-auto">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 ml-3">Menu Utama</p>
            <a href="{{ route('tamu.dashboard') }}" class="nav-item {{ request()->routeIs('tamu.dashboard') ? 'active shadow-sm dark:shadow-none' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-6 mb-3 ml-3">Reservasi</p>
            <a href="{{ route('tamu.reservasi', 'kamar') }}" class="nav-item {{ request()->is('tamu/reservasi/kamar') ? 'active shadow-sm dark:shadow-none' : '' }}">
                <i class="fas fa-bed"></i> Kamar Hotel
            </a>
            <a href="{{ route('tamu.reservasi', 'meja') }}" class="nav-item {{ request()->is('tamu/reservasi/meja') ? 'active shadow-sm dark:shadow-none' : '' }}">
                <i class="fas fa-utensils"></i> Meja Restoran
            </a>
            <a href="{{ route('tamu.reservasi', 'meeting') }}" class="nav-item {{ request()->is('tamu/reservasi/meeting') ? 'active shadow-sm dark:shadow-none' : '' }}">
                <i class="fas fa-handshake"></i> Ruang Meeting
            </a>

            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-6 mb-3 ml-3">Riwayat</p>
            <a href="{{ route('tamu.riwayat') }}" class="nav-item {{ request()->routeIs('tamu.riwayat') ? 'active shadow-sm dark:shadow-none' : '' }}">
                <i class="fas fa-history"></i> Riwayat Reservasi
            </a>
        </nav>

        <div class="p-4 border-t border-gray-100 dark:border-gray-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center py-2 px-4 border border-red-200 dark:border-gray-700 text-red-600 rounded-lg hover:bg-red-50 dark:hover:bg-gray-800 transition font-semibold" id="btnLogoutGlobal">
                    <i class="fas fa-sign-out-alt mr-2"></i> Keluar Akun
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 transition-colors duration-300">
        <header class="bg-white dark:bg-gray-900 shadow-sm p-6 flex flex-col sm:flex-row justify-between items-center sticky top-0 z-30 gap-4 border-b dark:border-gray-800">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">@yield('header_title')</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400" id="greetingText">@yield('header_subtitle', 'Selamat datang di Dashboard.')</p>
            </div>

            <div class="flex items-center gap-4">
                <button id="theme-toggle" class="p-2.5 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-xl border dark:border-gray-700 transition-all">
                    <i id="theme-toggle-dark-icon" class="hidden fas fa-moon"></i>
                    <i id="theme-toggle-light-icon" class="hidden fas fa-sun"></i>
                </button>

                <div class="flex items-center gap-3 bg-gray-50 dark:bg-gray-800 py-2 px-4 rounded-full border border-gray-200 dark:border-gray-700 shadow-sm">
                    <div class="hidden md:block mr-3 pr-3 border-r border-gray-300 dark:border-gray-600 text-sm font-bold text-gray-600 dark:text-gray-300">
                        <i class="far fa-clock text-red-500 mr-1"></i> <span id="liveTimeTamu">00:00:00</span>
                    </div>

                    <div class="w-9 h-9 rounded-full bg-red-600 text-white flex items-center justify-center font-bold text-lg shadow-inner">
                        {{ substr(Auth::user()->name ?? 'T', 0, 1) }}
                    </div>
                    <div class="flex flex-col text-sm font-bold leading-none">
                        <span class="dark:text-gray-100">{{ Auth::user()->name ?? 'Tamu Uji Coba' }}</span>
                        <span class="text-xs text-green-600 dark:text-green-400 mt-1">ONLINE</span>
                    </div>
                </div>
            </div>
        </header>

        @yield('content')

    </main>

    <script>
        // FUNGSI JAM REAL-TIME
        function updateClock() {
            const now = new Date();
            const timeEl = document.getElementById('liveTimeTamu');
            if (timeEl) {
                timeEl.innerText = now.toLocaleTimeString('id-ID') + ' WIB';
            }
        }
        setInterval(updateClock, 1000);
        updateClock();

        // SCRIPT TEMA
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        if (document.documentElement.classList.contains('dark')) { themeToggleLightIcon.classList.remove('hidden'); }
        else { themeToggleDarkIcon.classList.remove('hidden'); }

        themeToggleBtn.addEventListener('click', function() {
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');
            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark'); localStorage.setItem('color-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark'); localStorage.setItem('color-theme', 'light');
                }
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark'); localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark'); localStorage.setItem('color-theme', 'dark');
                }
            }
        });

        // EFEK LOGOUT
        document.getElementById('btnLogoutGlobal').addEventListener('click', function() {
            this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Keluar...';
            this.classList.add('opacity-75', 'cursor-not-allowed');
        });
    </script>

    @stack('scripts')
</body>
</html>
