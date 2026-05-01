@extends('layouts.admin')

@section('title', 'Kontrol Reservasi')
@section('header_title', 'Kontrol Reservasi')
@section('header_subtitle', 'Tutup Reservasi pada hari tertentu.')

@push('styles')
<style>
    /* Custom Scrollbar untuk Tabel */
    .custom-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
    .custom-scroll::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
    .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .custom-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    .dark .custom-scroll::-webkit-scrollbar-thumb { background: #4b5563; }

    /* Custom Input Admin */
    .form-input-admin {
        width: 100%; border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 0.75rem 1rem; font-size: 0.875rem; transition: all 0.2s; background-color: #f8fafc;
    }
    .form-input-admin:focus { border-color: #ef4444; outline: none; box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1); background-color: #ffffff; }

    /* Input Admin - Dark Mode */
    .dark .form-input-admin { background-color: #1f2937; border-color: #374151; color: #f3f4f6; }
    .dark .form-input-admin:focus { border-color: #ef4444; background-color: #111827; box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2); }
    .dark input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(1); } /
</style>
@endpush

@section('content')
<div class="p-6 sm:p-10 fade-in max-w-7xl 2xl:max-w-[90%] mx-auto w-full transition-colors">

    @if(session('success'))
        <div class="bg-green-50 dark:bg-gray-800 border-l-4 border-green-500 p-4 rounded-xl mb-6 shadow-sm flex items-start gap-3">
            <i class="fas fa-check-circle text-green-500 mt-1 text-lg"></i>
            <div>
                <p class="font-bold text-green-800 dark:text-green-400 text-base">Berhasil</p>
                <p class="text-sm text-green-600 dark:text-green-300">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 dark:bg-gray-800 border-l-4 border-red-500 p-4 rounded-xl mb-6 shadow-sm flex items-start gap-3">
            <i class="fas fa-exclamation-triangle text-red-500 mt-1 text-lg"></i>
            <div>
                <p class="font-bold text-red-800 dark:text-red-400 text-base">Gagal</p>
                <p class="text-sm text-red-600 dark:text-red-300">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-[2rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden flex flex-col transition-colors mb-6">

        <div class="bg-gray-900 p-8 border-b border-gray-800 flex justify-between items-center">
            <div>
                <h3 class="font-black text-white text-xl flex items-center gap-3">
                    <i class="fas fa-calendar-times text-red-500 text-2xl"></i> Manajemen Tutup Reservasi
                </h3>
                <p class="text-sm text-gray-400 mt-2">Mencegah tamu melakukan reservasi pada tanggal yang dipilih.</p>
            </div>
        </div>

        <div class="p-8 border-b border-gray-100 dark:border-gray-700 bg-white dark:bg-gray-800 transition-colors">
            <form action="{{ route('admin.kontrol.date.store') }}" method="POST" class="flex flex-col lg:flex-row gap-6 items-end" onsubmit="btnLoading(this)">
                @csrf

                <div class="w-full lg:w-1/4">
                    <label class="block text-xs font-black text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-3">Jenis</label>
                    <div class="relative">
                        <select name="type" required class="form-input-admin appearance-none font-bold cursor-pointer text-base">
                            <option value="" disabled selected>- Pilih Fasilitas -</option>
                            <option value="kamar">Kamar Hotel</option>
                            <option value="meja_restoran">Meja Restoran</option>
                            <option value="ruang_meeting">Ruang Meeting</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500 dark:text-gray-400"><i class="fas fa-chevron-down text-sm"></i></div>
                    </div>
                </div>

                <div class="w-full lg:w-1/4">
                    <label class="block text-xs font-black text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-3">Pilih Tanggal</label>
                    <input type="date" name="date" required min="{{ date('Y-m-d') }}" class="form-input-admin font-bold cursor-pointer text-gray-700 dark:text-gray-200 text-base">
                </div>

                <div class="w-full lg:w-2/4">
                    <label class="block text-xs font-black text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-3">Alasan Tutup</label>
                    <input type="text" name="note" class="form-input-admin text-base font-medium">
                </div>

                <div class="w-full lg:w-auto mt-4 lg:mt-0">
                    <button type="submit" class="w-full lg:w-auto bg-red-600 hover:bg-red-700 text-white font-bold py-3.5 px-8 rounded-xl transition duration-200 whitespace-nowrap shadow-md border dark:border-red-800 text-base flex items-center justify-center gap-2">
                        <i class="fas fa-lock"></i> Tutup
                    </button>
                </div>
            </form>
        </div>

        <div class="p-0 overflow-y-auto custom-scroll" style="max-height: 600px;">
            <table class="w-full text-left text-base">
                <thead class="bg-gray-50 dark:bg-gray-900 sticky top-0 shadow-sm z-10 transition-colors">
                    <tr>
                        <th class="px-8 py-5 text-xs font-black text-gray-500 dark:text-gray-400 uppercase tracking-widest border-b dark:border-gray-700">Fasilitas</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-500 dark:text-gray-400 uppercase tracking-widest border-b dark:border-gray-700">Tanggal Tutup</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-500 dark:text-gray-400 uppercase tracking-widest border-b dark:border-gray-700">Alasan Tutup</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-500 dark:text-gray-400 uppercase tracking-widest border-b dark:border-gray-700 text-center">Buka Reservasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($dates as $d)
                    <tr class="hover:bg-red-50 dark:hover:bg-gray-700/50 transition duration-150">
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-4">
                                @if($d->type == 'kamar')
                                    <div class="w-10 h-10 rounded-full bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 flex items-center justify-center text-lg"><i class="fas fa-bed"></i></div>
                                @elseif($d->type == 'meja_restoran')
                                    <div class="w-10 h-10 rounded-full bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 flex items-center justify-center text-lg"><i class="fas fa-utensils"></i></div>
                                @else
                                    <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center text-lg"><i class="fas fa-handshake"></i></div>
                                @endif
                                <span class="font-black text-gray-800 dark:text-gray-200 uppercase text-sm tracking-wide">{{ str_replace('_', ' ', $d->type) }}</span>
                            </div>
                        </td>

                        <td class="px-8 py-5">
                            <span class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-bold px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-600 text-sm">
                                <i class="far fa-calendar-alt text-gray-500 dark:text-gray-400 mr-2"></i> {{ date('d M Y', strtotime($d->date)) }}
                            </span>
                        </td>

                        <td class="px-8 py-5 text-gray-600 dark:text-gray-400 italic font-medium">
                            {{ $d->note ?? 'Tidak ada alasan khusus.' }}
                        </td>

                        <td class="px-8 py-5 text-center align-middle">
                            <form action="{{ route('admin.kontrol.date.delete', $d->id) }}" method="POST" onsubmit="return confirm('Apakah kamu yakin ingin membuka kembali tanggal ini untuk reservasi tamu?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-white dark:bg-gray-800 border border-green-500 dark:border-green-600 text-green-600 dark:text-green-500 hover:bg-green-50 dark:hover:bg-green-900/30 font-bold py-2 px-5 rounded-xl transition text-sm shadow-sm flex items-center justify-center gap-2 mx-auto">
                                    <i class="fas fa-unlock-alt"></i> Buka Kembali
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-16 text-center bg-white dark:bg-gray-800">
                            <div class="flex flex-col items-center justify-center text-gray-400 dark:text-gray-500">
                                <i class="fas fa-calendar-check text-6xl mb-4 text-green-300 dark:text-green-700/50"></i>
                                <p class="text-xl font-black text-gray-600 dark:text-gray-300 uppercase tracking-widest">Belum ada Reservasi yang Ditutup</p>
                                <p class="text-base mt-2 font-medium">Saat ini tidak ada Reservasi yang ditutup oleh sistem.</p>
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

@push('scripts')
<script>
    function btnLoading(form) {
        const btn = form.querySelector('button[type="submit"]');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
        btn.classList.add('opacity-75', 'cursor-not-allowed');
    }
</script>
@endpush
