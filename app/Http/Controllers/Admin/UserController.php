<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * TAMPILAN: Kelola Akun Staf (Admin & Receptionist)
     */
    public function create()
    {
        $users = User::whereIn('role', ['admin', 'receptionist'])
                    ->where('id', '!=', auth()->id())
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('admin.users.create', compact('users'));
    }

    /**
     * TAMPILAN: Daftar Tamu Terdaftar
     */
    public function indexTamu()
    {
        $guests = User::where('role', 'tamu')
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('admin.users.guests', compact('guests'));
    }

    /**
     * PROSES: Simpan Akun Staf Baru
     */
    public function store(Request $request)
    {
        // 1. Validasi Input & Pencegahan Email Ganda
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.unique' => 'Maaf, alamat email ini sudah terdaftar di sistem kami.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal harus 8 karakter.',
        ]);

        try {
            DB::statement("ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check");
        } catch (\Exception $e) {
        }

        // Simpan User Baru
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'receptionist',
        ]);

        return redirect()->back()->with('success', 'Akun Receptionist Berhasil Dibuat!');
    }

    /**
     * PROSES: Hapus Akun (Bisa untuk Staf maupun Tamu)
     */
    public function destroy(User $user)
    {
        // Admin tidak bisa menghapus akunnya sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }
        $emailDeleted = $user->email;
        $user->delete();
        return back()->with('success', "Akun dengan email $emailDeleted berhasil dihapus secara permanen!");
    }
}
