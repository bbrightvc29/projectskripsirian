@extends('layouts.app')

@section('title', 'Tentang Kami - Batam 1 Hotel')

@section('content')
    @push('styles')
    <style>
        .fade-in-element {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }
        .fade-in-element.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
    @endpush

    <section class="relative bg-gray-900 dark:bg-gray-900 py-24 md:py-32 overflow-hidden transition-colors">
        <div class="absolute inset-0">
            <img src={{ asset('images/fotohotel.jpeg') }} alt="Batam 1 Hotel Lobi" class="w-full h-full object-cover opacity-30 dark:opacity-20">
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center fade-in-element visible">
            <span class="text-red-500 font-bold tracking-widest uppercase mb-2 block">Profil</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Batam 1 Hotel</h1>
            <p class="text-lg text-gray-300 dark:text-gray-400 max-w-2xl mx-auto leading-relaxed">Kenyamanan eksklusif, kemewahan arsitektur modern, dan layanan profesional menanti Anda di jantung kota industri Batam.</p>
        </div>
    </section>

    <section class="py-20 bg-white dark:bg-gray-900 transition-colors">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 fade-in-element">
            <div class="flex items-center justify-center mb-8">
                <div class="w-16 h-1 bg-red-600 rounded-full"></div>
                <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mx-4">Cerita Kami</h2>
                <div class="w-16 h-1 bg-red-600 rounded-full"></div>
            </div>

            <div class="prose prose-lg text-gray-600 dark:text-gray-300 text-justify mx-auto leading-relaxed space-y-6">
                <p>
                    <strong class="text-gray-900 dark:text-gray-100">Batam 1 Hotel</strong> didirikan dengan satu visi utama yaitu memberikan kenyamanan dan pengalaman menginap yang tak terlupakan bagi setiap tamu, baik yang melakukan perjalanan bisnis maupun liburan keluarga. Terletak sangat strategis di pusat keramaian kota Batam, hotel kami menawarkan akses cepat dan mudah ke berbagai pusat perbelanjaan, kawasan bisnis terpadu, serta destinasi wisata ikonik di Kepulauan Riau.
                </p>
                <p>
                    Kami sangat memahami bahwa kenyamanan adalah prioritas absolut. Oleh karena itu, desain arsitektur kontemporer kami dipadukan secara harmonis dengan sentuhan budaya dan keramahan lokal yang autentik. Setiap sudut di Batam 1 Hotel dirancang cermat untuk memancarkan suasana yang hangat, elegan, dan menenangkan, yang akan langsung Anda rasakan sejak pertama kali melangkah masuk ke area lobby kami yang luas.
                </p>
                <p>
                    Dengan komitmen teguh terhadap keunggulan layanan, staf profesional kami siap melayani Anda 24 jam penuh dengan senyuman. Kami secara berkelanjutan terus berinovasi untuk menghadirkan standar fasilitas internasional. Mulai dari kamar tidur dengan tempat tidur premium, ragam kuliner lezat hasil kreasi koki andal di restoran kami, hingga ruang pertemuan yang dilengkapi dengan teknologi mutakhir untuk mendukung kesuksesan setiap acara Anda. Di Batam 1 Hotel, Anda bukan sekadar pelanggan, melainkan bagian dari keluarga kami.
                </p>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50 dark:bg-gray-900 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 fade-in-element">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">Fasilitas Unggulan</h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Tiga pilar layanan eksklusif kami yang dirancang khusus untuk memenuhi segala kebutuhan Anda.</p>
            </div>

            <div class="mb-16 fade-in-element">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 text-red-600 flex items-center justify-center text-2xl rounded-full shadow-inner">
                        <i class="fas fa-bed"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Kamar Eksklusif</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 group transition-colors">
                        <div class="h-48 overflow-hidden">
                            <img src={{ asset('images/kamar.jpeg') }} alt="Kamar Superior" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-4">
                            <h4 class="font-bold text-gray-900 dark:text-gray-100">Superior Room</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Nyaman dan minimalis untuk istirahat sempurna.</p>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 group transition-colors">
                        <div class="h-48 overflow-hidden">
                            <img src={{ asset('images/deluxe.jpeg') }} alt="Kamar Deluxe" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-4">
                            <h4 class="font-bold text-gray-900 dark:text-gray-100">Deluxe Room</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Lebih luas dengan pemandangan kota yang indah.</p>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 group transition-colors">
                        <div class="h-48 overflow-hidden">
                            <img src={{ asset('images/juniorsuite.jpeg') }} alt="Junior Suite" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-4">
                            <h4 class="font-bold text-gray-900 dark:text-gray-100">Junior Suite</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kemewahan ekstra dengan area bersantai terpisah.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-16 fade-in-element">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 text-red-600 rounded-full flex items-center justify-center text-2xl shadow-inner">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Restoran</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 group transition-colors">
                        <div class="h-48 overflow-hidden">
                            <img src={{ asset('images/restoran.jpeg') }} alt="Area Restoran Utama" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-4">
                            <h4 class="font-bold text-gray-900 dark:text-gray-100">Area Makan Utama</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kapasitas besar untuk sarapan dan makan malam.</p>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 group transition-colors">
                        <div class="h-48 overflow-hidden">
                            <img src={{ asset('images/restoran2.jpeg') }} alt="Lounge & Cafe" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-4">
                            <h4 class="font-bold text-gray-900 dark:text-gray-100">Restoran</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Area Restoran</p>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 group transition-colors">
                        <div class="h-48 overflow-hidden">
                            <img src={{ asset('images/restoran3.jpeg') }} alt="Private Dining" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-4">
                            <h4 class="font-bold text-gray-900 dark:text-gray-100">Area Restoran</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Restoran</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="fade-in-element">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 text-red-600 rounded-full flex items-center justify-center text-2xl shadow-inner">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Ruang Pertemuan</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 group transition-colors">
                        <div class="h-48 overflow-hidden">
                            <img src={{ asset('images/ruangmeeting.jpeg') }} alt="Meeting Boardroom" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-4">
                            <h4 class="font-bold text-gray-900 dark:text-gray-100">Meeting Style</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Ideal untuk rapat direksi dan presentasi penting.</p>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 group transition-colors">
                        <div class="h-48 overflow-hidden">
                            <img src={{ asset('images/meetingroom2.jpeg') }} alt="Meeting Seminar" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-4">
                            <h4 class="font-bold text-gray-900 dark:text-gray-100">Classroom Style</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Tata letak nyaman untuk seminar dan pelatihan.</p>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 group transition-colors">
                        <div class="h-48 overflow-hidden">
                            <img src={{ asset('images/meetingroom3.jpeg') }} alt="Ballroom" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-4">
                            <h4 class="font-bold text-gray-900 dark:text-gray-100">U-shape Style</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Ruang skala besar untuk acara skala nasional.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-16 fade-in-element">
                <a href="{{ route('login') }}" class="inline-block bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-600 text-white font-bold py-3 px-8 rounded-lg shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-1 border dark:border-transparent">
                    Buat Reservasi Sekarang <i class="fas fa-arrow-right ml-2"></i>
                </a>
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
            }, {
                threshold: 0.1
            });

            document.querySelectorAll('.fade-in-element').forEach(element => {
                observer.observe(element);
            });
        });
    </script>
    @endpush
@endsection
