<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan halaman registrasi.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Proses pendaftaran user baru.
     * ALUR: Register -> Verifikasi Email -> Kirim OTP WA (di OtpController)
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone_number' => ['required', 'numeric', 'digits_between:10,16'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 1. Simpan user ke Database
        // Catatan: otp_code tidak diisi di sini agar tidak balapan dengan email
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'role' => 'tamu',
            'otp_code' => null,
        ]);

        // 2. Jalankan Event Registered (Memicu pengiriman EMAIL verifikasi)
        event(new Registered($user));

        // 3. Login otomatis
        Auth::login($user);

        // 4. REDIREKSI KE EMAIL NOTICE (Bukan ke OTP)
        // User wajib klik link di email dulu baru bisa ke tahap selanjutnya
        return redirect()->route('verification.notice');
    }
}
