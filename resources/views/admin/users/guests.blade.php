@extends('layouts.admin')

@section('title', 'Daftar Tamu')
@section('header_title', 'Daftar Tamu')
@section('header_subtitle', 'Kelola dan pantau data tamu yang terdaftar di sistem.')

@section('content')
<div class="p-4 sm:p-8">
    @if(session('success'))
    <div class="mb-6 bg-green-500/10 border border-green-500/20 text-green-600 dark:text-green-400 p-4 rounded-2xl flex items-center gap-3">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-all duration-300">
        <div class="p-8 border-b border-gray-50 dark:border-gray-700/50 flex justify-between items-center bg-gray-50/50 dark:bg-gray-900/20">
            <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-3 text-lg">
                <i class="fas fa-users text-red-600"></i> Data Akun Tamu
            </h3>
            <div class="flex items-center gap-3">
                <span class="bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-tighter">
                    {{ $guests->count() }} Akun
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900/40 text-[10px] uppercase tracking-widest text-gray-400 font-black">
                        <th class="px-8 py-5">Nama</th>
                        <th class="px-8 py-5">Email</th>
                        <th class="px-8 py-5">Telepon</th>
                        <th class="px-8 py-5">Tanggal Registrasi</th>
                        <th class="px-8 py-5 text-right">Kelola Akun</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                    @forelse($guests as $guest)
                    <tr class="group hover:bg-gray-50/50 dark:hover:bg-gray-900/20 transition-all">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-red-100 dark:bg-red-900/30 text-red-600 rounded-full flex items-center justify-center font-bold text-sm shadow-sm">
                                    {{ strtoupper(substr($guest->name, 0, 1)) }}
                                </div>
                                <div class="font-bold text-gray-800 dark:text-white group-hover:text-red-600 transition-colors">
                                    {{ $guest->name }}
                                </div>
                            </div>
                        </td>

                        <td class="px-8 py-6">
                            <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 font-medium">
                                <i class="fas fa-envelope opacity-40 text-xs"></i>
                                {{ $guest->email }}
                            </div>
                        </td>

                        <td class="px-8 py-6">
                            <div class="flex items-center">
                                @if($guest->phone_number)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $guest->phone_number) }}" target="_blank" class="flex items-center gap-2 bg-green-500/10 text-green-600 dark:text-green-400 px-3 py-1.5 rounded-xl text-sm font-bold border border-green-500/20 hover:bg-green-500 hover:text-white transition-all">
                                        <i class="fab fa-whatsapp"></i>
                                        {{ $guest->phone_number }}
                                    </a>
                                @else
                                    <span class="text-gray-400 text-xs italic">Tidak ada nomor</span>
                                @endif
                            </div>
                        </td>

                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-gray-800 dark:text-gray-300">
                                {{ $guest->created_at->translatedFormat('d F Y') }}
                            </div>
                            <div class="text-[10px] text-gray-400 uppercase tracking-tighter">
                                {{ $guest->created_at->format('H:i') }} WIB
                            </div>
                        </td>

                        <td class="px-8 py-6 text-right">
                            <form action="{{ route('admin.users.destroy', $guest->id) }}" method="POST" onsubmit="return confirm('Hapus Akun Tamu ini secara permanen?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-9 h-9 bg-red-500/10 text-red-500 rounded-xl hover:bg-red-600 hover:text-white transition-all flex items-center justify-center ml-auto">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                            </form>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="text-gray-400 flex flex-col items-center gap-2">
                                <i class="fas fa-user-slash text-5xl mb-3 opacity-20"></i>
                                <p class="font-black text-lg">Belum Ada Tamu Terdaftar</p>
                                <p class="text-xs uppercase tracking-[0.2em] opacity-60">Belum ada Data</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
