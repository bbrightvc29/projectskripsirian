<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Batam 1 Hotel - Autentikasi</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600|poppins:400,600,700,800,900&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link rel="stylesheet" href="{{ asset('css/hotel-auth.css') }}">

        @stack('styles')
    </head>
    <body class="antialiased">
        <div class="hotel-auth-container">

            <div class="fixed top-5 px-4 w-full max-w-[420px] z-50">
                @if (session('status') || session('success'))
                    <div class="hotel-notify success">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('status') ?? session('success') }}</span>
                    </div>
                @endif

                @if (session('error') || $errors->any())
                    <div class="hotel-notify error">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>
                            @if($errors->any())

                            @else
                                {{ session('error') }}
                            @endif
                        </span>
                    </div>
                @endif
            </div>

            {{ $slot }}

        </div>

        <script src="{{ asset('js/hotel-auth.js') }}"></script>

        @stack('scripts')
    </body>
</html>
