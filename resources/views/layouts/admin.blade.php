<!DOCTYPE html>
<html lang="id" class="light"> <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - Batam 1 Hotel</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: { primary: '#dc2626', light: '#fef2f2' }
                    }
                }
            }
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
            border-radius: 12px; margin-bottom: 5px; transition: all 0.3s ease; font-weight: 500; text-decoration: none;
        }

        .nav-item:hover, .nav-item.active { background-color: #fef2f2; color: #dc2626; }
        .dark .nav-item { color: #9ca3af; }
        .dark .nav-item:hover, .dark .nav-item.active { background-color: #1f2937; color: #f87171; }
        .nav-item i { width: 24px; font-size: 1.1rem; margin-right: 10px; }

        .fade-in { animation: fadeIn 0.8s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .blink { animation: blinker 1.5s linear infinite; }
        @keyframes blinker { 50% { opacity: 0; } }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .dark ::-webkit-scrollbar-thumb { background: #4b5563; }
    </style>

    @stack('styles')
</head>
<body class="flex h-screen overflow-hidden bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200 transition-colors duration-300">

    <aside class="sidebar bg-white dark:bg-gray-900 shadow-xl h-full flex flex-col relative z-20 border-r dark:border-gray-800 transition-colors">
        <div class="p-6 border-b border-gray-100 dark:border-gray-800 text-center transition-colors">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-wider">
                <i class="fas fa-hotel text-red-600 mr-2"></i>BATAM 1
            </h2>
            <p class="text-[10px] text-gray-500 dark:text-gray-400 mt-1 uppercase tracking-widest font-bold">
                {{ Auth::user()->role == 'admin' ? 'Dashboard Admin' : 'Panel Resepsionis' }}
            </p>
        </div>

        <nav class="flex-1 p-4 overflow-y-auto">
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 ml-3">Menu Utama</p>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-6 mb-3 ml-3">Manajemen</p>

            @if(Auth::user()->role == 'admin')
            <a href="{{ route('admin.rooms.index') }}" class="nav-item {{ request()->routeIs('admin.rooms.index') ? 'active' : '' }}">
                <i class="fas fa-tasks"></i> Manajemen Reservasi
            </a>
            <a href="{{ route('admin.kontrol') }}" class="nav-item {{ request()->routeIs('admin.kontrol') ? 'active' : '' }}">
                <i class="fas fa-sliders-h"></i> Kontrol Reservasi
            </a>
            @endif

            <a href="{{ route('admin.monitoring') }}" class="nav-item {{ request()->routeIs('admin.monitoring') ? 'active' : '' }}">
                <i class="fas fa-desktop"></i> Monitoring Reservasi
            </a>

            @if(Auth::user()->role == 'admin')
            <a href="{{ route('admin.rooms.prices') }}" class="nav-item {{ request()->routeIs('admin.rooms.prices') ? 'active' : '' }}">
                <i class="fas fa-tags"></i> Kelola Harga
            </a>
            @endif

            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-6 mb-3 ml-3">Reporting</p>
            <a href="{{ route('admin.laporan') }}" class="nav-item {{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i> Laporan
            </a>

            @if(Auth::user()->role == 'admin')
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-6 mb-3 ml-3">User Control</p>

            <a href="{{ route('admin.users.create') }}" class="nav-item {{ request()->routeIs('admin.users.create') ? 'active' : '' }}">
                <i class="fas fa-user-plus"></i> Kelola Akun
            </a>

            <a href="{{ route('admin.users.guests') }}"
               class="nav-item {{ request()->routeIs('admin.users.guests') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Daftar Tamu
            </a>
            @endif
        </nav>

        <div class="p-4 border-t border-gray-100 dark:border-gray-800 transition-colors">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center py-2 px-4 border border-red-200 dark:border-gray-700 text-red-600 rounded-xl hover:bg-red-50 dark:hover:bg-gray-800 transition font-bold text-xs uppercase tracking-widest" id="btnLogoutAdmin">
                    <i class="fas fa-sign-out-alt mr-2"></i> Keluar Akun
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 transition-colors">
        <header class="bg-white dark:bg-gray-900 shadow-sm p-6 flex flex-col sm:flex-row justify-between items-center sticky top-0 z-30 gap-4 border-b dark:border-gray-800 transition-colors">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">@yield('header_title')</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400" id="greetingText">@yield('header_subtitle', 'Memuat sapaan...')</p>
            </div>

            <div class="flex items-center gap-4">
                <button id="theme-toggle" class="p-2.5 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-xl border border-transparent dark:border-gray-700 transition-all">
                    <i id="theme-toggle-dark-icon" class="hidden fas fa-moon"></i>
                    <i id="theme-toggle-light-icon" class="hidden fas fa-sun"></i>
                </button>

                <div class="flex items-center gap-3 bg-gray-50 dark:bg-gray-800 py-2 px-4 rounded-full border border-gray-200 dark:border-gray-700 shadow-sm transition-colors">
                    <div class="hidden md:block mr-3 pr-3 border-r border-gray-300 dark:border-gray-600 text-sm font-bold text-gray-600 dark:text-gray-300">
                        <i class="far fa-clock text-red-500 mr-1"></i> <span id="liveTimeGlobal">00:00:00</span>
                    </div>

                    <div class="w-9 h-9 rounded-full bg-red-600 text-white flex items-center justify-center font-bold text-lg shadow-inner">
                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold text-sm leading-none dark:text-gray-100">{{ Auth::user()->name ?? 'Staf' }}</span>
                        <span class="text-[9px] text-red-600 font-black mt-1 tracking-tighter uppercase">
                            <i class="fas fa-circle text-[6px] mr-1 blink"></i>{{ Auth::user()->role }} ONLINE
                        </span>
                    </div>
                </div>
            </div>
        </header>

        @yield('content')
    </main>

    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        if (document.documentElement.classList.contains('dark')) {
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
        }

        themeToggleBtn.addEventListener('click', function() {
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
        });

        function updateGlobalUI() {
            const now = new Date();
            const hour = now.getHours();
            const timeEl = document.getElementById('liveTimeGlobal');
            if (timeEl) timeEl.innerText = now.toLocaleTimeString('id-ID') + ' WIB';

            let greeting = 'Selamat Malam';
            if (hour >= 5 && hour < 12) greeting = 'Selamat Pagi';
            else if (hour >= 12 && hour < 15) greeting = 'Selamat Siang';
            else if (hour >= 15 && hour < 18) greeting = 'Selamat Sore';

            const greetEl = document.getElementById('greetingText');
            if (greetEl && (greetEl.innerText.includes('Memuat') || greetEl.innerText.includes('Selamat'))) {
                greetEl.innerText = greeting + ", selamat bertugas!";
            }
        }
        setInterval(updateGlobalUI, 1000);
        updateGlobalUI();
    </script>
    @stack('scripts')
</body>
</html>
