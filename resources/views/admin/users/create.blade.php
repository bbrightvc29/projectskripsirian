@extends('layouts.admin')

@section('title', 'Manajemen Akun Receptionist')
@section('header_title', 'Registrasi Staf')
@section('header_subtitle', 'Kelola akun staf Receptionist untuk operasional hotel.')

@section('content')
<div class="p-6 sm:p-10 fade-in max-w-7xl 2xl:max-w-[90%] mx-auto w-full transition-colors duration-300">

    @if(session('success'))
        <div class="mb-6 flex items-center gap-4 p-5 bg-green-500/10 border border-green-500/50 rounded-[2rem] animate-pulse">
            <div class="bg-green-500 text-white w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 shadow-lg shadow-green-500/20">
                <i class="fas fa-check-circle text-xl"></i>
            </div>
            <div>
                <h4 class="text-green-500 font-black text-sm uppercase tracking-wider">Berhasil!</h4>
                <p class="text-green-400/80 text-[11px] font-medium leading-tight">{{ session('success') }}</p>
            </div>
            <button type="button" class="ml-auto text-green-500/50 hover:text-green-500 transition-colors" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-[2rem]">
            <ul class="list-disc list-inside text-xs text-red-600 dark:text-red-400 font-bold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">

        <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-700 p-8 sm:p-10 flex flex-col h-full transition-all duration-300">

            <div class="flex justify-between items-center mb-8 shrink-0">
                <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-3 text-lg uppercase tracking-wider">
                    <i class="fas fa-user-plus text-red-600"></i> Tambahkan Akun
                </h3>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="flex flex-col flex-1" id="regForm">
                @csrf
                <div class="space-y-6 flex-1">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-2 ml-1 tracking-widest">Nama</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl p-4 text-sm focus:border-red-500 focus:ring-0 outline-none transition-all dark:text-white">
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-2 ml-1 tracking-widest">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl p-4 text-sm focus:border-red-500 focus:ring-0 outline-none transition-all dark:text-white">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-2 ml-1 tracking-widest">Password</label>
                            <input type="password" name="password"
                                class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl p-4 text-sm focus:border-red-500 focus:ring-0 outline-none transition-all dark:text-white">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-2 ml-1 tracking-widest">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" required
                                class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl p-4 text-sm focus:border-red-500 focus:ring-0 outline-none transition-all dark:text-white">
                        </div>
                    </div>

                    <div class="p-4 bg-blue-50 dark:bg-blue-900/10 rounded-2xl border border-blue-100 dark:border-blue-800/30 flex items-start gap-3 mt-2">
                        <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                        <p class="text-[10px] text-blue-700 dark:text-blue-400 font-medium leading-relaxed">
                            Akun ini akan otomatis memiliki hak akses sebagai <strong class="font-black">Receptionist</strong>.
                        </p>
                    </div>
                </div>
                <div class="pt-8 mt-auto shrink-0">
                    <button type="submit" id="btnSubmit" class="w-full bg-red-600 hover:bg-red-700 text-white font-black py-4 rounded-2xl transition-all shadow-xl shadow-red-600/20 uppercase text-xs tracking-widest active:scale-95 flex items-center justify-center gap-2 transform hover:-translate-y-1">
                        <span>Simpan</span>
                    </button>
                </div>
            </form>
        </div>


        <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden h-full flex flex-col transition-all duration-300">

            <div class="p-8 border-b border-gray-50 dark:border-gray-700/50 flex justify-between items-center bg-gray-50/50 dark:bg-gray-900/20 shrink-0">
                <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-3 text-lg uppercase tracking-wider">
                    <i class="fas fa-users-cog text-red-600"></i> Daftar Akun
                </h3>
                <span class="bg-gray-900 dark:bg-gray-700 text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest">
                    {{ $users->count() ?? 0 }} Akun
                </span>
            </div>

            <div class="p-0 overflow-y-auto flex-1 custom-scroll">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-gray-50/50 dark:bg-gray-900/50 text-gray-400 dark:text-gray-500 text-[10px] uppercase font-black tracking-widest border-b border-gray-100 dark:border-gray-700 sticky top-0 z-10 backdrop-blur-sm">
                        <tr>
                            <th class="px-8 py-5">Nama</th>
                            <th class="px-8 py-5 text-center">Role</th>
                            <th class="px-8 py-5 text-center">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                        @forelse($users as $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition align-middle h-fit">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-gray-900 dark:bg-gray-700 text-white flex items-center justify-center font-bold text-lg shadow-sm uppercase">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900 dark:text-white text-base">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <span class="px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest border
                                    {{ $user->role == 'admin' ? 'bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400 border-purple-200 dark:border-purple-800' : 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 border-green-200 dark:border-green-800' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $user->name }} secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-10 h-10 rounded-xl bg-red-50 dark:bg-red-900/30 text-red-500 hover:bg-red-600 hover:text-white transition-all flex items-center justify-center mx-auto shadow-sm active:scale-90 transform hover:-translate-y-0.5">
                                        <i class="fas fa-trash-alt text-sm"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr class="h-full">
                            <td colspan="3" class="px-8 text-center align-middle">
                                <div class="flex flex-col items-center justify-center text-gray-300 dark:text-gray-600 h-full py-20">
                                    <i class="fas fa-user-slash text-5xl mb-4"></i>
                                    <span class="text-xs font-bold uppercase tracking-widest text-gray-400">Belum ada Akun Receptionist</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: '<span class="text-white uppercase font-black tracking-tighter">Berhasil!</span>',
            html: '<span class="text-gray-400 text-sm font-medium">{{ session("success") }}</span>',
            background: '#111827',
            confirmButtonColor: '#ef4444',
            iconColor: '#10b981',
            timer: 4000,
            timerProgressBar: true,
            showConfirmButton: false,
            customClass: {
                popup: 'rounded-[2.5rem] border border-gray-700 shadow-2xl',
            }
        });
    @endif

    document.getElementById('regForm').addEventListener('submit', function() {
        const btn = document.getElementById('btnSubmit');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin text-lg"></i>';
        btn.classList.add('opacity-80');
    });
</script>
@endsection
