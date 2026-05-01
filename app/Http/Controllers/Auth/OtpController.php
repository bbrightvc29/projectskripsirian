<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class OtpController extends Controller
{
    /**
     * Tampilkan halaman verifikasi OTP.
     * ALUR BARU: Cek jika email sudah verif, baru kirim OTP WhatsApp.
     */
    public function show() {
        $user = Auth::user();

        // 1. Jika user belum punya kode OTP (masuk pertama kali setelah verif email)
        if (!$user->otp_code) {
            $otp = rand(1111, 9999);
            $user->update(['otp_code' => $otp]);

            // 2. Format nomor HP ke standar 62 (Fonnte)
            $target = $user->phone_number;
            if (str_starts_with($target, '0')) {
                $target = '62' . substr($target, 1);
            } elseif (str_starts_with($target, '8')) {
                $target = '62' . $target;
            }

            // 3. Kirim via WhatsApp API Fonnte
            try {
                Http::withoutVerifying()->withHeaders([
                    'Authorization' => env('FONNTE_TOKEN'),
                ])->post('https://api.fonnte.com/send', [
                    'target' => $target,
                    'message' => "Halo $user->name, Email Anda berhasil diverifikasi! Ini adalah kode OTP WhatsApp Anda: *$otp*. Masukkan kode ini untuk mulai menggunakan layanan Batam 1 Hotel.",
                ]);
            } catch (\Exception $e) {
                \Log::error("Gagal kirim WA saat show: " . $e->getMessage());
            }
        }

        return view('auth.otp-verify');
    }

    /**
     * Proses verifikasi kode OTP yang dimasukkan user.
     */
    public function verify(Request $request) {
        $request->validate([
            'otp' => 'required'
        ]);

        $user = Auth::user();

        $inputOtp = trim($request->otp);
        $dbOtp = trim($user->otp_code);

        if (!empty($dbOtp) && $inputOtp == $dbOtp) {
            $user->update([
                'phone_verified_at' => now(),
                'otp_code' => null
            ]);

            return redirect()->route('tamu.dashboard')->with('success', 'Nomor HP Berhasil Diverifikasi!');
        }

        return back()->withErrors(['otp' => 'Kode OTP salah. Silakan periksa kembali WhatsApp Anda.']);
    }

    /**
     * Proses kirim ulang kode OTP via WhatsApp.
     */
    public function resend() {
        $user = Auth::user();

        $otp = rand(1111, 9999);
        $user->update(['otp_code' => $otp]);

        $target = $user->phone_number;
        if (str_starts_with($target, '0')) {
            $target = '62' . substr($target, 1);
        } elseif (str_starts_with($target, '8')) {
            $target = '62' . $target;
        }

        try {
            Http::withoutVerifying()->withHeaders([
                'Authorization' => env('FONNTE_TOKEN'),
            ])->post('https://api.fonnte.com/send', [
                'target' => $target,
                'message' => "Halo $user->name, ini adalah kode OTP baru Anda: *$otp*. Segera masukkan kode ini untuk mengaktifkan akun Batam 1 Hotel Anda.",
            ]);
        } catch (\Exception $e) {
            \Log::error("Gagal kirim ulang WA: " . $e->getMessage());
        }

        return back()->with('success', 'Kode OTP baru telah dikirim ke WhatsApp Anda.');
    }
}
