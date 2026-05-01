<x-guest-layout>
    <div class="hotel-card">
        <div class="hotel-brand">
            <i class="fas fa-lock"></i> BATAM 1 HOTEL
        </div>
        <div class="hotel-subtitle">Lupa Password</div>

        <div class="mb-6 text-sm text-gray-600 text-center leading-relaxed">
            Masukkan alamat email kamu
        </div>

        <x-auth-session-status class="mb-4 p-3 bg-green-50 text-green-700 rounded-xl text-center text-xs font-bold uppercase tracking-widest border border-green-100" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="hotel-input-group">
                <x-input-label for="email" :value="__('Email Akun')" />
                <x-text-input id="email" class="hotel-input mt-1" type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="mt-8">
                <button type="submit" class="btn-hotel-primary">
                    {{ __('Reset Akun') }}
                </button>
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('login') }}" class="hotel-link-small uppercase tracking-widest text-[10px]">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Login
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
