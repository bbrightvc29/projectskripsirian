<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();
    $request->session()->regenerate();

    $welcomeMsg = 'Selamat Datang Kembali, ' . $request->user()->name . '!';

    // Arahkan berdasarkan role dengan membawa session sukses yang sama
    if ($request->user()->role === 'admin') {
        return redirect()->intended('/admin/dashboard')->with('success_login', $welcomeMsg);
    } elseif ($request->user()->role === 'receptionist') {
        return redirect()->intended('/admin/dashboard')->with('success_login', $welcomeMsg);
    }

    return redirect()->intended('/tamu/dashboard')->with('success_login', $welcomeMsg);
}
    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
