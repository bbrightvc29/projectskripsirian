<x-guest-layout>
    <div class="hotel-card">
        <div class="hotel-brand">
            <i class="fas fa-hotel"></i> BATAM 1 HOTEL
        </div>
        <div class="hotel-subtitle">Silakan Masuk ke Akun Kamu</div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="hotel-input-group">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="hotel-input" type="email" name="email" :value="old('email')" required autofocus />
            </div>

            <div class="hotel-input-group">
                <div class="flex justify-between items-center mb-1">
                    <x-input-label for="password" :value="__('Password')" />
                    <a class="hotel-link-small" href="{{ route('password.request') }}">Lupa Password?</a>
                </div>
                <x-text-input id="password" class="hotel-input" type="password" name="password" required />
            </div>

            <div class="flex items-center mb-6">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                <span class="ml-2 text-xs font-bold text-gray-500 uppercase tracking-wider">Ingat Saya</span>
            </div>

            <button type="submit" class="btn-hotel-primary">
                LOGIN
            </button>

            <div class="mt-4">
                @if (session('status'))
                    <div class="hotel-notify-inline success">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="hotel-notify-inline error">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        Email atau password salah.
                    </div>
                @endif
            </div>

            <div class="hotel-footer-text text-center uppercase tracking-widest">
                Belum punya akun? <br>
                <a href="{{ route('register') }}" class="text-red-600 font-black hover:underline mt-1 inline-block">Daftar Sekarang</a>
            </div>
        </form>
    </div>
</x-guest-layout>
