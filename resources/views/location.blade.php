@extends('layouts.app')

@section('title', 'Lokasi - Batam 1 Hotel')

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

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">

    <div class="text-center mb-12 fade-up">
        <h4 class="text-red-600 dark:text-red-500 font-bold tracking-widest uppercase text-sm mb-2 transition-colors">Peta & Navigasi</h4>
        <h1 class="text-3xl md:text-5xl font-black text-gray-900 dark:text-white mb-4 transition-colors">Lokasi</h1>
        <div class="w-16 h-1.5 bg-red-600 dark:bg-red-600 rounded-full mx-auto mb-6 transition-colors"></div>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto text-lg transition-colors">Temukan kami dengan mudah di pusat keramaian Kota Batam. Sangat strategis dan dekat dengan berbagai pusat bisnis serta hiburan.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-stretch">

        <div class="lg:col-span-2 fade-up" style="transition-delay: 100ms;">
            <div class="bg-white dark:bg-gray-800 rounded-3xl overflow-hidden shadow-xl border border-gray-100 dark:border-gray-700 h-[400px] lg:h-[600px] relative group transition-colors duration-300">

                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.056!2d104.0083908!3d1.1450953!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d989ea615b2cf9%3A0xf7f2b78f25b28112!2sBatam%201%20Hotel!5e0!3m2!1sid!2sid!4v1710000000000!5m2!1sid!2sid"
                    class="absolute inset-0 w-full h-full border-0 transition-transform duration-700"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>

                <div class="absolute top-4 right-4 bg-white/95 dark:bg-gray-900/90 backdrop-blur-sm px-4 py-2 rounded-xl shadow-lg font-bold text-gray-900 dark:text-gray-200 flex items-center gap-2 pointer-events-none transition-colors border dark:border-gray-700">
                    <i class="fas fa-map-pin text-red-600 dark:text-red-500 text-xl"></i> Batam 1 Hotel
                </div>
            </div>
        </div>

        <div class="fade-up" style="transition-delay: 200ms;">
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 p-8 h-full flex flex-col transition-colors duration-300">

                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 border-b border-gray-100 dark:border-gray-700 pb-4 transition-colors">Informasi Kontak</h3>

                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-500 flex items-center justify-center shrink-0 mt-1 shadow-inner transition-colors">
                            <i class="fas fa-map-marker-alt text-xl"></i>
                        </div>
                        <div>
                            <h5 class="font-bold text-gray-900 dark:text-white mb-1">Alamat Lengkap</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Komplek Sarana Wisata Batamia, Jl. Komp. Bumi Indah, Lubuk Baja Kota, Kec. Lubuk Baja, Kota Batam, Kepulauan Riau 29432</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-500 flex items-center justify-center shrink-0 mt-1 shadow-inner transition-colors">
                            <i class="fas fa-phone-alt text-xl"></i>
                        </div>
                        <div>
                            <h5 class="font-bold text-gray-900 dark:text-white mb-1">Nomor Telepon</h5>
                            <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">+62 823-2233-1818</p>
                        </div>
                    </div>
                </div>

                <div class="my-8 border-t border-gray-100 dark:border-gray-700 transition-colors"></div>

                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-5 transition-colors">Akses Terdekat</h3>
                <ul class="space-y-4 mb-8">
                    <li class="flex items-center gap-4 text-gray-600 dark:text-gray-300 text-sm transition-colors">
                        <div class="w-10 h-10 rounded-xl bg-gray-50 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 border border-gray-100 dark:border-gray-600 shadow-sm transition-colors"><i class="fas fa-shopping-bag"></i></div>
                        <span class="font-medium">5 Menit ke Nagoya Hill Mall</span>
                    </li>
                    <li class="flex items-center gap-4 text-gray-600 dark:text-gray-300 text-sm transition-colors">
                        <div class="w-10 h-10 rounded-xl bg-gray-50 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 border border-gray-100 dark:border-gray-600 shadow-sm transition-colors"><i class="fas fa-ship"></i></div>
                        <span class="font-medium">15 Menit ke Harbour Bay Ferry</span>
                    </li>
                    <li class="flex items-center gap-4 text-gray-600 dark:text-gray-300 text-sm transition-colors">
                        <div class="w-10 h-10 rounded-xl bg-gray-50 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 border border-gray-100 dark:border-gray-600 shadow-sm transition-colors"><i class="fas fa-plane"></i></div>
                        <span class="font-medium">30 Menit ke Bandara Hang Nadim</span>
                    </li>
                </ul>

                <a href="https://www.google.com/maps/dir/?api=1&destination=Batam+1+Hotel,+Batam" target="_blank" class="mt-auto flex items-center justify-center gap-2 bg-gray-900 dark:bg-gray-700 border border-transparent dark:border-gray-600 hover:bg-red-600 dark:hover:bg-red-700 text-white font-bold py-4 px-6 rounded-xl transition-all shadow-lg hover:shadow-red-500/30 transform hover:-translate-y-1 w-full text-center">
                    <i class="fas fa-directions text-xl"></i> Buka Petunjuk Arah
                </a>
            </div>
        </div>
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
