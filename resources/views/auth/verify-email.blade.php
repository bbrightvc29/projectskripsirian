<x-guest-layout>
    <div class="hotel-card text-center">
        <div class="hotel-brand">
            <i class="fas fa-hotel"></i> BATAM 1 HOTEL
        </div>
        <div class="hotel-subtitle">Verifikasi Email Kamu</div>

        <div class="mb-8 flex justify-center">
            <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center shadow-inner">
                <i class="fas fa-envelope-open-text text-3xl text-red-600"></i>
            </div>
        </div>

        <div class="text-sm text-gray-600 mb-8 leading-relaxed">
            Terima kasih telah mendaftar! Silakan verifikasi dengan mengklik tautan yang baru saja kami kirimkan ke Email Kamu.
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-6 font-bold text-[10px] text-green-600 bg-green-50 p-3 rounded-xl uppercase tracking-widest border border-green-100">
                Tautan verifikasi baru telah dikirim!
            </div>
        @endif

        <div class="space-y-4">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn-hotel-primary">
                    {{ __('KIRIM ULANG') }}
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="hotel-link-small text-xs font-black uppercase hover:text-red-600 transition-colors tracking-widest">
                    Keluar Akun
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
