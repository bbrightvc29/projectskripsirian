@extends('layouts.app')

@section('title', 'Beranda - Batam 1 Hotel')

@section('content')

@push('styles')
<style>
    .fade-up {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.8s ease-out;
    }
    .fade-up.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>
@endpush

<section class="relative w-full h-[85vh] min-h-[600px] flex items-center justify-center overflow-hidden -mt-8">

    <img src="{{ asset('images/fotohotel.jpeg') }}" alt="Batam 1 Hotel" class="absolute inset-0 w-full h-full object-cover">

    <div class="absolute inset-0 bg-black/60 dark:bg-gray-900/80 transition-colors duration-300"></div>

    <div class="relative z-10 text-center px-4 w-full max-w-5xl fade-up visible">
        <span class="text-red-500 font-bold tracking-[0.2em] uppercase mb-4 block md:text-lg">Selamat Datang Di</span>
        <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white mb-6 tracking-tight drop-shadow-lg">
            Batam 1 Hotel
        </h1>
        <p class="text-gray-200 text-lg md:text-2xl mb-10 max-w-3xl mx-auto font-light leading-relaxed drop-shadow-md">
            Temukan perpaduan sempurna antara keramahan lokal dan standar pelayanan internasional untuk pengalaman menginap yang tak terlupakan.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('login') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-10 rounded-full shadow-2xl transition-all transform hover:-translate-y-1 text-lg">
                Reservasi Sekarang
            </a>
            <a href="{{ route('contact') }}" class="bg-white/20 backdrop-blur-md border border-white/40 hover:bg-white/30 text-white font-bold py-4 px-10 rounded-full transition-all text-lg">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

<section class="relative z-20 -mt-20 mx-auto max-w-4xl px-4 fade-up visible" style="transition-delay: 200ms;">
    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-8 border border-gray-100 dark:border-gray-700 transition-colors duration-300">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center divide-y sm:divide-y-0 sm:divide-x divide-gray-200 dark:divide-gray-700">
            <div class="p-4">
                <i class="fas fa-bed text-3xl text-red-500 mb-3"></i>
                <h3 class="text-4xl font-black text-gray-900 dark:text-white mb-1">62</h3>
                <p class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">Kamar Eksklusif</p>
            </div>
            <div class="p-4">
                <i class="fas fa-utensils text-3xl text-orange-500 mb-3"></i>
                <h3 class="text-4xl font-black text-gray-900 dark:text-white mb-1">15</h3>
                <p class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">Meja Restoran</p>
            </div>
            <div class="p-4">
                <i class="fas fa-handshake text-3xl text-blue-500 mb-3"></i>
                <h3 class="text-4xl font-black text-gray-900 dark:text-white mb-1">4</h3>
                <p class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">Ruang Meeting</p>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 overflow-hidden">
    <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
        <div class="w-full lg:w-1/2 fade-up">
            <div class="flex items-center gap-3 mb-4">
                <div class="h-1 w-10 bg-red-600 rounded-full"></div>
                <h4 class="text-red-600 font-bold tracking-widest uppercase text-sm">Tentang Batam 1 Hotel</h4>
            </div>

            <h2 class="text-4xl md:text-5xl font-black text-gray-900 dark:text-white mb-6 leading-tight">
                Kenyamanan Anda Adalah Prioritas Utama Kami
            </h2>

            <p class="text-gray-600 dark:text-gray-400 mb-8 text-lg leading-relaxed">
                Hadir untuk memenuhi kebutuhan akomodasi Anda di pusat Kota Batam. Baik untuk perjalanan bisnis yang dinamis maupun liburan keluarga yang santai, kami menawarkan layanan personal yang dirancang khusus untuk kenyamanan maksimal Anda.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-10">
                <div class="flex items-center gap-4 bg-gray-50 dark:bg-gray-800 p-4 rounded-xl border border-gray-100 dark:border-gray-700 transition-colors">
                    <div class="w-10 h-10 rounded-full bg-green-100 dark:bg-gray-700 text-green-600 flex items-center justify-center text-lg"><i class="fas fa-map-marker-alt"></i></div>
                    <span class="text-gray-800 dark:text-gray-200 font-bold text-sm">Lokasi Sangat Strategis</span>
                </div>
                <div class="flex items-center gap-4 bg-gray-50 dark:bg-gray-800 p-4 rounded-xl border border-gray-100 dark:border-gray-700 transition-colors">
                    <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-gray-700 text-blue-600 flex items-center justify-center text-lg"><i class="fas fa-clock"></i></div>
                    <span class="text-gray-800 dark:text-gray-200 font-bold text-sm">Resepsionis 24 Jam</span>
                </div>
                <div class="flex items-center gap-4 bg-gray-50 dark:bg-gray-800 p-4 rounded-xl border border-gray-100 dark:border-gray-700 transition-colors">
                    <div class="w-10 h-10 rounded-full bg-orange-100 dark:bg-gray-700 text-orange-600 flex items-center justify-center text-lg"><i class="fas fa-wifi"></i></div>
                    <span class="text-gray-800 dark:text-gray-200 font-bold text-sm">Wi-Fi Kecepatan Tinggi</span>
                </div>
                <div class="flex items-center gap-4 bg-gray-50 dark:bg-gray-800 p-4 rounded-xl border border-gray-100 dark:border-gray-700 transition-colors">
                    <div class="w-10 h-10 rounded-full bg-purple-100 dark:bg-gray-700 text-purple-600 flex items-center justify-center text-lg"><i class="fas fa-parking"></i></div>
                    <span class="text-gray-800 dark:text-gray-200 font-bold text-sm">Parkir Luas & Aman</span>
                </div>
            </div>

            <a href="{{ route('about') }}" class="inline-flex items-center gap-2 bg-gray-900 dark:bg-gray-800 text-white hover:bg-red-600 dark:hover:bg-gray-700 font-bold py-4 px-8 rounded-xl transition shadow-lg border border-transparent dark:border-gray-700">
                Jelajahi Profil Kami <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="w-full lg:w-1/2 relative fade-up" style="transition-delay: 200ms;">
            <div class="absolute inset-0 bg-red-600 rounded-3xl transform translate-x-6 translate-y-6"></div>
            <img src="{{ asset('images/fotohotel.jpeg') }}" alt="Gedung Batam 1 Hotel" class="relative rounded-3xl shadow-xl w-full h-[500px] object-cover border-4 border-white dark:border-gray-800 transition-colors">
        </div>
    </div>
</section>

<section class="bg-gray-50 dark:bg-gray-900 py-24 border-t border-gray-200 dark:border-gray-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-16 fade-up">
            <h4 class="text-red-600 dark:text-red-500 font-bold tracking-widest uppercase text-sm mb-2">Area</h4>
            <h2 class="text-4xl font-black text-gray-900 dark:text-gray-100">Batam 1 Hotel</h2>
            <div class="w-16 h-1 bg-red-600 mx-auto mt-4 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="relative h-[400px] rounded-3xl overflow-hidden shadow-lg group fade-up">
                <img src={{ asset('images/lobby.jpeg') }}
                     alt="Lobby"
                     class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex items-end p-8">
                    <div>
                        <span class="bg-red-600 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2 inline-block">Lobby</span>
                        <h3 class="text-2xl font-bold text-white">Lobby Utama</h3>
                    </div>
                </div>
            </div>

            <div class="relative h-[400px] rounded-3xl overflow-hidden shadow-lg group fade-up" style="transition-delay: 150ms;">
                <img src={{ asset('images/areahotel.jpeg') }}
                     alt="Area Hotel"
                     class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex items-end p-8">
                    <div>
                        <span class="bg-red-600 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2 inline-block">Area</span>
                        <h3 class="text-2xl font-bold text-white">Area Hotel</h3>
                    </div>
                </div>
            </div>

            <div class="relative h-[400px] rounded-3xl overflow-hidden shadow-lg group fade-up" style="transition-delay: 300ms;">
                <img src={{ asset('images/rooftop.jpeg') }}
                     alt="Rooftop"
                     class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex items-end p-8">
                    <div>
                        <span class="bg-red-600 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2 inline-block">Lantai Atas</span>
                        <h3 class="text-2xl font-bold text-white">Rooftop</h3>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="py-20 relative overflow-hidden bg-red-600 border-t border-red-700 dark:border-gray-800 transition-colors mt-0">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>
    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center fade-up">
        <h2 class="text-3xl md:text-5xl font-black text-white mb-6 leading-tight">Siap Merasakan Pengalaman <br> Menginap Terbaik?</h2>
        <p class="text-red-100 mb-10 text-lg max-w-2xl mx-auto">Lakukan reservasi langsung melalui website resmi kami dan dapatkan penawaran eksklusif.</p>
        <a href="{{ route('login') }}" class="inline-block bg-white text-red-600 hover:bg-gray-100 font-black py-4 px-12 rounded-full shadow-2xl transition-all transform hover:-translate-y-1 text-lg uppercase tracking-wider">
            Booking Sekarang
        </a>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-up').forEach(element => {
            observer.observe(element);
        });
    });
</script>
@endpush

@endsection
