@extends('layouts.app')

@section('title', 'Kontak Kami - Batam 1 Hotel')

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
    .input-focus:focus {
        border-color: #dc2626;
        box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.1);
        outline: none;
    }
    .dark .input-focus:focus {
        border-color: #ef4444;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.2);
    }
</style>
@endpush

<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">

    <div class="text-center mb-16 fade-up">
        <h4 class="text-red-600 dark:text-red-500 font-bold tracking-widest uppercase text-sm mb-2 transition-colors">Bantuan & Dukungan</h4>
        <h1 class="text-3xl md:text-5xl font-black text-gray-900 dark:text-white mb-4 transition-colors">Hubungi Kami</h1>
        <div class="w-16 h-1.5 bg-red-600 dark:bg-red-600 rounded-full mx-auto mb-6 transition-colors"></div>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto text-lg transition-colors">Punya pertanyaan seputar fasilitas hotel atau butuh bantuan untuk reservasi rombongan? Tim layanan pelanggan kami siap membantu Anda 24/7.</p>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-3xl shadow-2xl border border-gray-100 dark:border-gray-800 overflow-hidden flex flex-col lg:flex-row fade-up transition-colors duration-300" style="transition-delay: 100ms;">

        <div class="w-full lg:w-2/5 bg-gray-900 dark:bg-black text-white p-10 md:p-12 flex flex-col justify-center relative overflow-hidden transition-colors duration-300">
            <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-red-600 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
            <div class="absolute -top-20 -left-20 w-64 h-64 bg-orange-600 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>

            <div class="relative z-10">
                <h3 class="text-2xl md:text-3xl font-bold mb-3">Informasi Kontak</h3>
                <p class="text-gray-400 mb-12 text-sm leading-relaxed">Pilih salah satu metode di bawah ini untuk terhubung langsung dengan resepsionis atau tim marketing kami.</p>

                <div class="space-y-8">
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 rounded-full bg-white/10 dark:bg-gray-800 flex items-center justify-center text-red-500 text-xl shrink-0 transition-colors">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs uppercase font-bold tracking-wider mb-1">Telepon</p>
                            <p class="text-lg font-semibold tracking-wide text-white">+62 778-408-6000</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 rounded-full bg-white/10 dark:bg-gray-800 flex items-center justify-center text-green-400 text-xl shrink-0 transition-colors">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs uppercase font-bold tracking-wider mb-1">WhatsApp Fast Respon</p>
                            <p class="text-lg font-semibold tracking-wide text-white">+62 823-2233-1818</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 rounded-full bg-white/10 dark:bg-gray-800 flex items-center justify-center text-yellow-400 text-xl shrink-0 transition-colors">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs uppercase font-bold tracking-wider mb-1">Email Resmi</p>
                            <p class="text-lg font-semibold tracking-wide text-white">stay.batam1hotel@gmail.com</p>
                        </div>
                    </div>
                </div>

                <div class="mt-16 pt-8 border-t border-gray-700/50">
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-widest mb-4">Ikuti Kami</p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 dark:bg-gray-800 flex items-center justify-center hover:bg-red-600 dark:hover:bg-red-700 transition"><i class="fab fa-instagram text-white"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 dark:bg-gray-800 flex items-center justify-center hover:bg-red-600 dark:hover:bg-red-700 transition"><i class="fab fa-facebook-f text-white"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-3/5 p-10 md:p-12">
            <h3 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white mb-8 transition-colors">Kirimkan Pesan</h3>

            <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 transition-colors">Nama Lengkap <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400 dark:text-gray-500"></i>
                        </div>
                        <input type="text" name="name" required placeholder="Cth: Budi Santoso" class="input-focus w-full pl-11 pr-4 py-3.5 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 transition-colors">Alamat Email <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-at text-gray-400 dark:text-gray-500"></i>
                        </div>
                        <input type="email" name="email" required placeholder="Cth: budi@email.com" class="input-focus w-full pl-11 pr-4 py-3.5 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 transition-colors">Isi Pesan Anda <span class="text-red-500">*</span></label>
                    <textarea name="message" rows="5" required placeholder="Tuliskan pertanyaan, keluhan, atau permintaan khusus Anda di sini..." class="input-focus w-full p-4 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-all resize-none"></textarea>
                </div>

                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-gray-900 dark:bg-red-700 hover:bg-red-600 dark:hover:bg-red-600 text-white font-bold py-4 rounded-xl transition-all shadow-lg hover:shadow-red-500/30 transform hover:-translate-y-1 border dark:border-transparent">
                    <i class="fas fa-paper-plane"></i> KIRIM PESAN SEKARANG
                </button>

                <p class="text-xs text-center text-gray-400 dark:text-gray-500 font-medium mt-4 transition-colors">
                    <i class="fas fa-lock mr-1"></i> Data Anda aman dan tidak akan dibagikan ke pihak ketiga.
                </p>
            </form>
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
