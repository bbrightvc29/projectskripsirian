<x-guest-layout>
    <div class="hotel-card text-center">
        <div class="hotel-brand">
            <i class="fas fa-hotel"></i> BATAM 1 HOTEL
        </div>
        <div class="hotel-subtitle">Verifikasi WhatsApp</div>

        <p class="text-[11px] text-gray-400 font-bold mb-8 uppercase tracking-widest leading-relaxed">
            Kode 4 digit telah dikirim ke nomor: <br>
            <span class="text-red-600 text-sm font-black">{{ auth()->user()->phone_number }}</span>
        </p>
        <br>

        @if (session('success'))
            <div class="mb-6 text-[10px] font-black text-green-600 bg-green-50 p-4 rounded-2xl border border-green-100 uppercase tracking-widest">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('otp.submit') }}" class="space-y-8">
            @csrf

            <div class="hotel-input-group">
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-4 tracking-widest">
                    Masukkan Kode
                </label>
                <input type="text" name="otp" maxlength="4" required autofocus
                    class="hotel-input hotel-input-otp shadow-inner">

                <x-input-error :messages="$errors->get('otp')" class="mt-4" />
            </div>

            <button type="submit" class="btn-hotel-primary">
                {{ __('LOGIN') }}
            </button>
        </form>

        <div class="mt-10 pt-6 border-t border-gray-100 flex flex-col gap-4">
            <form method="POST" action="{{ route('otp.resend') }}">
                @csrf
                <button type="submit" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline">
                    Kirim Ulang OTP
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-[10px] font-black text-gray-400 uppercase hover:text-red-500 tracking-widest transition-colors">
                    Ganti Nomor / Keluar
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
