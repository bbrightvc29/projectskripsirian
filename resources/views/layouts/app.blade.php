<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Batam 1 Hotel')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            primary: '#dc2626',
                            light: '#fef2f2',
                        }
                    }
                }
            }
        }
    </script>

    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .navbar-scrolled {
            background-color: rgba(255, 255, 255, 0.98);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .dark .navbar-scrolled {
            background-color: rgba(17, 24, 39, 0.98);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5);
        }

        .nav-link {
            color: #4b5563;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }
        .dark .nav-link {
            color: #d1d5db;
        }

        .nav-link:hover, .nav-link.active {
            color: #dc2626 !important;
            background-color: #fef2f2 !important;
        }
        .dark .nav-link:hover, .dark .nav-link.active {
            color: #f87171 !important;
            background-color: #7f1d1d !important;
        }

        .hotel-notify-global {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
            border-left-width: 4px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            animation: slideDown 0.5s cubic-bezier(0.18, 0.89, 0.32, 1.28);
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        main { flex-grow: 1; }
    </style>

    @stack('styles')
</head>
<body class="antialiased bg-[#f8f9fa] dark:bg-gray-900 text-gray-800 dark:text-gray-200 transition-colors duration-300">

    <nav id="mainNavbar" class="fixed w-full z-50 transition-all duration-300 bg-white dark:bg-gray-900 shadow-sm py-3 border-b border-gray-100 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">

                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="bg-red-600 text-white p-2 rounded-lg group-hover:bg-red-700 transition">
                        <i class="fas fa-hotel text-xl"></i>
                    </div>
                    <span class="font-bold text-2xl text-gray-900 dark:text-white tracking-tight">Batam 1 Hotel</span>
                </a>

                <div class="md:hidden flex items-center gap-2">
                    <button id="theme-toggle-mobile" type="button" class="text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none rounded-lg text-lg p-2.5">
                        <i id="theme-toggle-dark-icon-mobile" class="hidden fas fa-moon"></i>
                        <i id="theme-toggle-light-icon-mobile" class="hidden fas fa-sun"></i>
                    </button>

                    <button id="mobileMenuBtn" class="text-gray-600 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 focus:outline-none p-2">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>

                <div class="hidden md:flex items-center space-x-2">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="fas fa-home mr-1"></i> Beranda
                    </a>
                    <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                        <i class="fas fa-info-circle mr-1"></i> Tentang Kami
                    </a>
                    <a href="{{ route('location') }}" class="nav-link {{ request()->routeIs('location') ? 'active' : '' }}">
                        <i class="fas fa-map-marker-alt mr-1"></i> Lokasi
                    </a>
                    <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                        <i class="fas fa-envelope mr-1"></i> Kontak
                    </a>

                    <div class="h-6 border-l border-gray-300 dark:border-gray-700 mx-2"></div>

                    <button id="theme-toggle" type="button" class="text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none rounded-lg text-sm p-2.5 mr-2 transition-colors">
                        <i id="theme-toggle-dark-icon" class="hidden fas fa-moon text-lg"></i>
                        <i id="theme-toggle-light-icon" class="hidden fas fa-sun text-lg"></i>
                    </button>

                    @auth
                        @if(auth()->user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 bg-blue-50 dark:bg-gray-800 text-blue-800 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-gray-700 font-bold px-4 py-2 rounded-lg transition">
                                <i class="fas fa-user-shield"></i> Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('tamu.dashboard') }}" class="flex items-center gap-2 bg-green-50 dark:bg-gray-800 text-green-700 dark:text-green-400 hover:bg-green-100 dark:hover:bg-gray-700 font-bold px-4 py-2 rounded-lg transition">
                                <i class="fas fa-th-large"></i> Dashboard Tamu
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="ml-2 inline">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 border border-red-500 text-red-600 hover:bg-red-50 dark:border-gray-700 dark:text-red-400 dark:hover:bg-gray-800 font-bold px-4 py-2 rounded-lg transition">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="flex items-center gap-2 bg-gray-900 dark:bg-gray-800 border border-transparent dark:border-gray-700 text-white hover:bg-red-600 dark:hover:border-red-500 font-bold px-6 py-2 rounded-lg transition shadow-md">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <div id="mobileMenu" class="md:hidden hidden bg-white dark:bg-gray-900 border-t border-gray-100 dark:border-gray-800 absolute w-full shadow-lg mt-3">
            <div class="px-4 pt-2 pb-6 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-3 rounded-md font-medium text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-gray-800"><i class="fas fa-home w-6"></i> Beranda</a>
                <a href="{{ route('about') }}" class="block px-3 py-3 rounded-md font-medium text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-gray-800"><i class="fas fa-info-circle w-6"></i> Tentang Kami</a>
                <a href="{{ route('location') }}" class="block px-3 py-3 rounded-md font-medium text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-gray-800"><i class="fas fa-map-marker-alt w-6"></i> Lokasi</a>
                <a href="{{ route('contact') }}" class="block px-3 py-3 rounded-md font-medium text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-gray-800"><i class="fas fa-envelope w-6"></i> Kontak</a>

                <div class="border-t border-gray-200 dark:border-gray-800 mt-4 pt-4 pb-2">
                    @auth
                        @if(auth()->user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-blue-600 dark:text-blue-400 font-bold"><i class="fas fa-user-shield w-6"></i> Dashboard Admin</a>
                        @else
                            <a href="{{ route('tamu.dashboard') }}" class="block px-3 py-2 text-green-600 dark:text-green-400 font-bold"><i class="fas fa-th-large w-6"></i> Dashboard Tamu</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="mt-2">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 text-red-600 dark:text-red-400 font-bold"><i class="fas fa-sign-out-alt w-6"></i> Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block text-center bg-red-600 dark:bg-gray-800 dark:border dark:border-gray-700 text-white font-bold px-4 py-3 rounded-lg mx-3 mt-2"><i class="fas fa-sign-in-alt mr-2"></i> Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="pt-24 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
            @if(session('success'))
                <div class="hotel-notify-global bg-green-50 dark:bg-gray-800 border-green-500" id="alertSuccess">
                    <div class="flex items-center gap-4">
                        <div class="bg-green-500 text-white p-2 rounded-full shadow-lg">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-green-600 dark:text-green-400 opacity-80">Berhasil</p>
                            <p class="text-green-900 dark:text-green-100 font-semibold text-sm leading-tight">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button onclick="closeAlert('alertSuccess')" class="text-green-400 hover:text-green-600 transition">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="hotel-notify-global bg-red-50 dark:bg-gray-800 border-red-500" id="alertError">
                    <div class="flex items-center gap-4">
                        <div class="bg-red-500 text-white p-2 rounded-full shadow-lg">
                            <i class="fas fa-exclamation-triangle text-xs"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-red-600 dark:text-red-400 opacity-80">Terjadi Kesalahan</p>
                            <p class="text-red-900 dark:text-red-100 font-semibold text-sm leading-tight">{{ session('error') }}</p>
                        </div>
                    </div>
                    <button onclick="closeAlert('alertError')" class="text-red-400 hover:text-red-600 transition">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="bg-gray-900 text-gray-300 pt-16 pb-8 border-t-4 border-red-600 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
                <div>
                    <h5 class="text-white text-xl font-bold mb-6 flex items-center gap-2">
                        <i class="fas fa-hotel text-red-500"></i> Batam 1 Hotel
                    </h5>
                    <p class="text-sm leading-relaxed mb-6">Nikmati perpaduan sempurna antara keramahan lokal dan standar internasional untuk pengalaman menginap yang tak terlupakan di Batam 1 Hotel</p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-red-600 transition-colors"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-red-600 transition-colors"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-red-600 transition-colors"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>

                <div>
                    <h5 class="text-white text-lg font-bold mb-6">Hubungi Kami</h5>
                    <ul class="space-y-4 text-sm">
                        <li class="flex items-start gap-3">
                            <i class="fas fa-map-marker-alt text-red-500 mt-1"></i>
                            <span>Komplek Sarana Wisata Batamia, Jl. Komp. Bumi Indah, Lubuk Baja, Kota Batam, Kepri 29432</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-phone text-red-500"></i>
                            <span>+62 778-408-6000</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-envelope text-red-500"></i>
                            <span>stay.batam1hotel@gmail.com</span>
                        </li>
                    </ul>
                </div>

                <div>
                    <h5 class="text-white text-lg font-bold mb-6">Jam Operasional</h5>
                    <div class="bg-gray-800 rounded-xl p-5 space-y-3 border border-gray-700">
                        <div class="flex justify-between items-center border-b border-gray-700 pb-2">
                            <span class="text-sm"><i class="fas fa-sign-in-alt text-green-400 mr-2"></i> Check-in</span>
                            <span class="font-bold text-white">14:00 WIB</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-700 pb-2">
                            <span class="text-sm"><i class="fas fa-sign-out-alt text-orange-400 mr-2"></i> Check-out</span>
                            <span class="font-bold text-white">12:00 WIB</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm"><i class="fas fa-concierge-bell text-red-400 mr-2"></i> Resepsionis</span>
                            <span class="font-bold text-white">24 Jam</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} Batam 1 Hotel (Project Skripsi Muhammad Riansyah) (2221034)</p>
                <div class="flex gap-4">
                    <a href="#" class="hover:text-white transition">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-white transition">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function closeAlert(id) {
            const el = document.getElementById(id);
            if(el) {
                el.style.opacity = '0';
                el.style.transform = 'translateY(-10px)';
                el.style.transition = 'all 0.4s ease';
                setTimeout(() => el.remove(), 400);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            if(document.getElementById('alertSuccess')) setTimeout(() => closeAlert('alertSuccess'), 6000);
            if(document.getElementById('alertError')) setTimeout(() => closeAlert('alertError'), 6000);
        });

        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        });

        window.addEventListener('scroll', function() {
            const nav = document.getElementById('mainNavbar');
            if (window.scrollY > 20) {
                nav.classList.add('navbar-scrolled', 'py-2');
                nav.classList.remove('py-3');
            } else {
                nav.classList.remove('navbar-scrolled', 'py-2');
                nav.classList.add('py-3');
            }
        });

        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
        const themeToggleDarkIconMobile = document.getElementById('theme-toggle-dark-icon-mobile');
        const themeToggleLightIconMobile = document.getElementById('theme-toggle-light-icon-mobile');

        function setInitialIcons() {
            if (document.documentElement.classList.contains('dark')) {
                themeToggleLightIcon.classList.remove('hidden');
                themeToggleLightIconMobile.classList.remove('hidden');
            } else {
                themeToggleDarkIcon.classList.remove('hidden');
                themeToggleDarkIconMobile.classList.remove('hidden');
            }
        }
        setInitialIcons();

        function toggleTheme() {
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');
            themeToggleDarkIconMobile.classList.toggle('hidden');
            themeToggleLightIconMobile.classList.toggle('hidden');

            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
        }

        document.getElementById('theme-toggle').addEventListener('click', toggleTheme);
        document.getElementById('theme-toggle-mobile').addEventListener('click', toggleTheme);
    </script>

    @stack('scripts')
</body>
</html>
