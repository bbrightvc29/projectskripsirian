@extends('layouts.admin')

@section('title', 'Kelola Harga Fasilitas')
@section('header_title', 'Kelola Harga Fasilitas')
@section('header_subtitle', 'Atur penyesuaian harga untuk periode tertentu.')

@push('styles')
<style>
    .form-input-admin {
        width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 0.6rem 1rem;
        font-size: 0.9rem;
        transition: all 0.2s ease;
        background-color: #ffffff;
        color: #1e293b;
    }
    .dark .form-input-admin {
        background-color: #111827;
        border-color: #374151;
        color: #f3f4f6;
    }
    .form-input-admin:focus {
        border-color: #dc2626;
        outline: none;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
    }

    .tab-btn { transition: all 0.3s ease; font-size: 0.875rem; }
    .tab-btn.active {
        background-color: #ffffff;
        color: #dc2626 !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    .dark .tab-btn.active {
        background-color: #1f2937;
        color: #f87171 !important;
    }

    .tab-pane { display: none; }
    .tab-pane.active { display: block; animation: fadeIn 0.3s ease-out; }

    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>
@endpush

@section('content')
<div class="p-4 sm:p-8 transition-colors duration-300 w-full mx-auto">

    @if(session('success'))
    <div class="mb-6">
        <div class="bg-green-500/10 border border-green-500/20 text-green-700 dark:text-green-400 p-4 rounded-xl flex items-center gap-3 shadow-sm">
            <i class="fas fa-check-circle"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    <div class="flex flex-wrap gap-2 mb-8 bg-gray-200/50 dark:bg-gray-800/50 p-1.5 rounded-2xl w-fit border border-gray-200 dark:border-gray-700">
        <button class="tab-btn active px-8 py-2 rounded-xl font-bold flex items-center gap-2 text-gray-500 dark:text-gray-400" onclick="switchTab(this, 'pane-harga-kamar')">
            <i class="fas fa-bed"></i> Atur Harga Kamar
        </button>
        <button class="tab-btn px-8 py-2 rounded-xl font-bold flex items-center gap-2 text-gray-500 dark:text-gray-400" onclick="switchTab(this, 'pane-harga-meeting')">
            <i class="fas fa-handshake"></i> Atur Harga Ruang Meeting
        </button>
    </div>

    <div id="tab-container" class="w-full">

        <div id="pane-harga-kamar" class="tab-pane active">
            <div class="bg-white dark:bg-gray-800 rounded-[2rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-all duration-300">
                <div class="p-6 border-b border-gray-50 dark:border-gray-700/50 flex items-center gap-4 bg-gray-50/50 dark:bg-gray-900/30">
                    <div class="w-10 h-10 bg-red-600 text-white rounded-xl flex items-center justify-center text-lg shadow-md">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-gray-800 dark:text-white leading-tight">Atur Harga Kamar</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Update harga per malam.</p>
                    </div>
                </div>

                <div class="p-8">
                    <form action="{{ route('admin.rooms.update-price') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-end">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1 tracking-wider">Tipe Kamar</label>
                                <select name="room_type" class="form-input-admin" required>
                                    <option value="Superior">Superior Room</option>
                                    <option value="Deluxe">Deluxe Room</option>
                                    <option value="Junior Suite">Junior Suite</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-3 lg:col-span-2">
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1 tracking-wider">Dari Tanggal</label>
                                    <input type="date" name="start_date" required class="form-input-admin">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1 tracking-wider">Sampai Tanggal</label>
                                    <input type="date" name="end_date" required class="form-input-admin">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1 tracking-wider">Harga Baru :</label>
                                <input type="number" name="new_price" placeholder="750000" required class="form-input-admin font-bold">
                            </div>
                            <div class="lg:col-span-4 mt-2">
                                <button type="submit" class="w-full lg:w-fit px-10 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition-all shadow-lg shadow-red-600/20 uppercase text-[11px] tracking-widest flex items-center justify-center gap-2">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="pane-harga-meeting" class="tab-pane">
            <div class="bg-white dark:bg-gray-800 rounded-[2rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-all duration-300">
                <div class="p-6 border-b border-gray-50 dark:border-gray-700/50 flex items-center gap-4 bg-gray-50/50 dark:bg-gray-900/30">
                    <div class="w-10 h-10 bg-red-600 text-white rounded-xl flex items-center justify-center text-lg shadow-md">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-gray-800 dark:text-white leading-tight">Atur Harga Ruang Meeting</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Update harga per jam .</p>
                    </div>
                </div>

                <div class="p-8">
                    <form action="{{ route('admin.meetings.update-price') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-end">
                            <div class="grid grid-cols-2 gap-3 lg:col-span-2">
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1 tracking-wider">Dari Tanggal</label>
                                    <input type="date" name="start_date" required class="form-input-admin">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1 tracking-wider">Sampai Tanggal</label>
                                    <input type="date" name="end_date" required class="form-input-admin">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1 tracking-wider">Harga Baru :</label>
                                <input type="number" name="new_price" placeholder="300000" required class="form-input-admin font-bold">
                            </div>
                            <div>
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition-all shadow-lg shadow-red-600/20 uppercase text-[11px] tracking-widest flex items-center justify-center gap-2">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function switchTab(btn, paneId) {
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => {
            b.classList.remove('active');
            b.classList.add('text-gray-500', 'dark:text-gray-400');
        });

        const selectedPane = document.getElementById(paneId);
        if (selectedPane) selectedPane.classList.add('active');
        btn.classList.add('active');
        btn.classList.remove('text-gray-500', 'dark:text-gray-400');
    }
</script>
@endpush
