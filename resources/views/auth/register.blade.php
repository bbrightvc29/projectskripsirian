<x-guest-layout>
    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"/>
    @endpush

    <div class="hotel-card">
        <div class="hotel-brand">
            <i class="fas fa-hotel"></i> BATAM 1 HOTEL
        </div>
        <div class="hotel-subtitle">Registrasi Akun Baru</div>

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <div class="hotel-input-group">
                <x-input-label for="name" :value="__('Nama Lengkap')" />
                <x-text-input id="name" class="hotel-input mt-1" type="text" name="name" :value="old('name')" required autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="hotel-input-group mt-4">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="hotel-input mt-1" type="email" name="email" :value="old('email')" required />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="hotel-input-group mt-4">
                <x-input-label for="phone_number" :value="__('No.Telepon')" />
                <input id="phone_number" class="hotel-input mt-1" type="tel" name="phone_display" required />

                <input type="hidden" name="phone_number" id="full_phone_number">
                <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div class="hotel-input-group">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="hotel-input mt-1" type="password" name="password" required autocomplete="new-password" />
                </div>
                <div class="hotel-input-group">
                    <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
                    <x-text-input id="password_confirmation" class="hotel-input mt-1" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />

            <div class="mt-8">
                <button type="submit" class="btn-hotel-primary">
                    {{ __('DAFTAR') }}
                </button>
            </div>

            <div class="mt-8 text-center hotel-footer-text uppercase tracking-widest">
                Sudah punya akun? <br>
                <a href="{{ route('login') }}" class="hotel-link-highlight hover:underline mt-1 inline-block">Login disini</a>
            </div>
        </form>
    </div>

    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
        <script>
            const phoneInput = document.querySelector("#phone_number");
            const fullPhoneHidden = document.querySelector("#full_phone_number");

            const iti = window.intlTelInput(phoneInput, {
                initialCountry: "id",
                preferredCountries: ["id", "sg", "my"],
                separateDialCode: true,
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
            });

            document.getElementById('registerForm').addEventListener('submit', function(e) {
                const password = document.getElementById('password').value;
                const confirm = document.getElementById('password_confirmation').value;

                if (password !== confirm) {
                    alert('Konfirmasi kata sandi tidak cocok!');
                    e.preventDefault();
                    return;
                }
                const fullNumber = iti.getNumber();
                fullPhoneHidden.value = fullNumber.replace('+', '');
            });
        </script>
    @endpush
</x-guest-layout>
