@extends('layouts.admin')

@section('title', 'Manajemen Reservasi')
@section('header_title', 'Manajemen Reservasi')
@section('header_subtitle', 'Kelola Stok Fasilitas.')

@push('styles')
<style>
    .form-input-admin {
        width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 0.65rem 0.85rem;
        font-size: 0.875rem;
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

    .tab-btn { transition: all 0.3s ease; }
    .tab-btn.active {
        background-color: #ffffff;
        color: #dc2626 !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }
    .dark .tab-btn.active {
        background-color: #1f2937;
        color: #f87171 !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .tab-pane { display: none; }
    .tab-pane.active { display: block; animation: slideUp 0.4s ease-out; }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@section('content')
<div class="p-4 sm:p-8 transition-colors duration-300">

    @if(session('success') || session('error') || $errors->any())
    <div class="mb-8 space-y-3">
        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/20 text-green-600 dark:text-green-400 p-4 rounded-2xl flex items-center gap-3">
                <i class="fas fa-check-circle text-lg"></i> <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-500/10 border border-red-500/20 text-red-600 dark:text-red-400 p-4 rounded-2xl flex items-center gap-3">
                <i class="fas fa-exclamation-circle text-lg"></i> <span class="font-bold text-sm">{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="bg-red-500/10 border border-red-500/20 text-red-600 dark:text-red-400 p-4 rounded-2xl flex items-center gap-3">
                    <i class="fas fa-exclamation-circle text-lg"></i> <span class="font-bold text-sm">{{ $error }}</span>
                </div>
            @endforeach
        @endif
    </div>
    @endif

    <div class="flex flex-wrap gap-2 mb-10 bg-gray-200/50 dark:bg-gray-800/50 p-1.5 rounded-[1.25rem] w-fit border border-gray-200 dark:border-gray-700">
        <button class="tab-btn active px-7 py-2.5 rounded-2xl font-bold text-sm flex items-center gap-2 text-gray-500 dark:text-gray-400" onclick="switchTab(this, 'pane-kamar')">
            <i class="fas fa-bed"></i> Kamar Hotel
        </button>
        <button class="tab-btn px-7 py-2.5 rounded-2xl font-bold text-sm flex items-center gap-2 text-gray-500 dark:text-gray-400" onclick="switchTab(this, 'pane-meja')">
            <i class="fas fa-utensils"></i> Meja Restoran
        </button>
        <button class="tab-btn px-7 py-2.5 rounded-2xl font-bold text-sm flex items-center gap-2 text-gray-500 dark:text-gray-400" onclick="switchTab(this, 'pane-meeting')">
            <i class="fas fa-handshake"></i> Ruang Meeting
        </button>
    </div>

    <div id="tab-container">

        <div id="pane-kamar" class="tab-pane active">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden h-fit transition-all duration-300">
                    <div class="p-8 border-b border-gray-50 dark:border-gray-700/50 flex justify-between items-center bg-gray-50/50 dark:bg-gray-900/20">
                        <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-3 text-lg"><i class="fas fa-database text-red-600"></i> Master Stok Kamar</h3>
                        <span class="bg-red-600 text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-tighter">{{ $rooms->count() }} Unit</span>
                    </div>
                    <div class="p-8">
                        <form action="{{ route('admin.rooms.store') }}" method="POST">
                            @csrf
                            <div class="space-y-5">
                                <div class="grid grid-cols-2 gap-5">
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Kode</label><input type="text" name="prefix" required class="form-input-admin"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Jumlah</label><input type="number" name="jumlah" required class="form-input-admin"></div>
                                </div>
                                <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Tipe Kamar</label>
                                    <select name="room_type" class="form-input-admin" required>
                                        <option value="Superior">Superior</option><option value="Deluxe">Deluxe</option><option value="Junior Suite">Junior Suite</option>
                                    </select>
                                </div>
                                <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Harga</label><input type="number" name="price" required class="form-input-admin"></div>
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-black py-4 rounded-[1.25rem] transition-all shadow-lg shadow-red-600/20 uppercase text-xs tracking-widest">Simpan</button>
                            </div>
                        </form>
                        <form action="{{ route('admin.rooms.truncate') }}" method="POST" class="mt-4" onsubmit="return confirm('Kosongkan semua stok kamar hotel?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full border border-red-500/30 text-red-500 text-[10px] font-black py-2 rounded-xl hover:bg-red-500 hover:text-white transition-all uppercase tracking-widest">
                                <i class="fas fa-trash-alt mr-1"></i> Kosongkan Semua Stok Kamar
                            </button>
                        </form>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden h-fit transition-all duration-300">
                    <div class="p-8 border-b border-gray-50 dark:border-gray-700/50 bg-gray-50/50 dark:bg-gray-900/20">
                        <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-3 text-lg"><i class="fas fa-bolt text-red-600"></i> Update Stok Harian</h3>
                    </div>
                    <div class="p-8">
                        <form action="{{ route('admin.generate-stock') }}" method="POST">
                            @csrf
                            <div class="space-y-5">
                                <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Tipe Kamar</label>
                                    <select name="room_type" class="form-input-admin" required>
                                        <option value="Superior">Superior</option><option value="Deluxe">Deluxe</option><option value="Junior Suite">Junior Suite</option>
                                    </select>
                                </div>
                                <div class="grid grid-cols-2 gap-5">
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Dari Tanggal</label><input type="date" name="start_date" required class="form-input-admin"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Sampai Tanggal</label><input type="date" name="end_date" required class="form-input-admin"></div>
                                </div>
                                <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Jumlah</label><input type="number" name="quota" required class="form-input-admin"></div>
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-black py-4 rounded-[1.25rem] transition-all shadow-lg shadow-red-600/20 uppercase text-xs tracking-widest">Simpan</button>
                            </div>
                        </form>
                        <form action="{{ route('admin.rooms.reset-stock') }}" method="POST" class="mt-4" onsubmit="return confirm('Reset semua stok harian kamar?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full border border-red-500/30 text-red-500 text-[10px] font-black py-2 rounded-xl hover:bg-red-500 hover:text-white transition-all uppercase tracking-widest">
                                <i class="fas fa-history mr-1"></i> Reset Semua Stok Kamar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="pane-meja" class="tab-pane">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden h-fit transition-all duration-300">
                    <div class="p-8 border-b border-gray-50 dark:border-gray-700/50 flex justify-between items-center bg-gray-50/50 dark:bg-gray-900/20">
                        <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-3 text-lg"><i class="fas fa-utensils text-red-600"></i> Master Stok Meja</h3>
                        <span class="bg-red-600 text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-tighter">{{ $tables->count() }} Unit</span>
                    </div>
                    <div class="p-8">
                        <form action="{{ route('admin.tables.store') }}" method="POST">
                            @csrf
                            <div class="space-y-5">
                                <div class="grid grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Kode</label>
                                        <input type="text" name="prefix" required class="form-input-admin">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Jumlah</label>
                                        <input type="number" name="jumlah" required class="form-input-admin">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Kapasitas</label>
                                    <input type="number" name="capacity" required class="form-input-admin">
                                </div>
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-black py-4 rounded-[1.25rem] transition-all shadow-lg shadow-red-600/20 uppercase text-xs tracking-widest">Simpan</button>
                            </div>
                        </form>
                        <form action="{{ route('admin.tables.truncate') }}" method="POST" class="mt-4" onsubmit="return confirm('Hapus semua stok meja restoran?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full border border-red-500/30 text-red-500 text-[10px] font-black py-2 rounded-xl hover:bg-red-500 hover:text-white transition-all uppercase tracking-widest">
                                <i class="fas fa-trash-alt mr-1"></i> Kosongkan Semua Stok Meja
                            </button>
                        </form>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden h-fit transition-all duration-300">
                    <div class="p-8 border-b border-gray-50 dark:border-gray-700/50 bg-gray-50/50 dark:bg-gray-900/20">
                        <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-3 text-lg"><i class="fas fa-bolt text-red-600"></i> Update Stok Harian</h3>
                    </div>
                    <div class="p-8">
                        <form action="{{ route('admin.tables.generate-stock') }}" method="POST">
                            @csrf
                            <div class="space-y-5">
                                <div class="grid grid-cols-2 gap-5">
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Dari Tanggal</label><input type="date" name="start_date" required class="form-input-admin"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Sampai Tanggal</label><input type="date" name="end_date" required class="form-input-admin"></div>
                                </div>
                                <div class="grid grid-cols-2 gap-5">
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Jumlah</label><input type="number" name="quota" required class="form-input-admin"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Kapasitas</label><input type="number" name="capacity" required class="form-input-admin"></div>
                                </div>
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-black py-4 rounded-[1.25rem] transition-all shadow-lg shadow-red-600/20 uppercase text-xs tracking-widest">Simpan</button>
                            </div>
                        </form>
                        <form action="{{ route('admin.tables.reset-stock') }}" method="POST" class="mt-4" onsubmit="return confirm('Reset semua stok harian meja?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full border border-red-500/30 text-red-500 text-[10px] font-black py-2 rounded-xl hover:bg-red-500 hover:text-white transition-all uppercase tracking-widest">
                                <i class="fas fa-history mr-1"></i> Reset Semua Stok Meja
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="pane-meeting" class="tab-pane">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden h-fit transition-all duration-300">
                    <div class="p-8 border-b border-gray-50 dark:border-gray-700/50 flex justify-between items-center bg-gray-50/50 dark:bg-gray-900/20">
                        <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-3 text-lg"><i class="fas fa-handshake text-red-600"></i> Master Stok Ruang Meeting</h3>
                        <span class="bg-red-600 text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-tighter">{{ $meetings->count() }} Unit</span>
                    </div>
                    <div class="p-8">
                        <form action="{{ route('admin.meetings.store') }}" method="POST">
                            @csrf
                            <div class="space-y-5">
                                <div class="grid grid-cols-2 gap-5">
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Kode</label><input type="text" name="prefix" required class="form-input-admin"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Jumlah</label><input type="number" name="jumlah" required class="form-input-admin"></div>
                                </div>
                                <div class="grid grid-cols-2 gap-5">
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Kapasitas</label><input type="number" name="capacity" required class="form-input-admin"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Harga / Jam</label><input type="number" name="price_per_hour" required class="form-input-admin"></div>
                                </div>
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-black py-4 rounded-[1.25rem] transition-all shadow-lg shadow-red-600/20 uppercase text-xs tracking-widest">Simpan</button>
                            </div>
                        </form>
                        <form action="{{ route('admin.meetings.truncate') }}" method="POST" class="mt-4" onsubmit="return confirm('Hapus semua stok ruang meeting?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full border border-red-500/30 text-red-500 text-[10px] font-black py-2 rounded-xl hover:bg-red-500 hover:text-white transition-all uppercase tracking-widest">
                                <i class="fas fa-trash-alt mr-1"></i> Kosongkan Semua Stok Ruang Meeting
                            </button>
                        </form>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden h-fit transition-all duration-300">
                    <div class="p-8 border-b border-gray-50 dark:border-gray-700/50 bg-gray-50/50 dark:bg-gray-900/20">
                        <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-3 text-lg"><i class="fas fa-bolt text-red-600"></i> Update Stok Harian</h3>
                    </div>
                    <div class="p-8">
                        <form action="{{ route('admin.meetings.generate-stock') }}" method="POST">
                            @csrf
                            <div class="space-y-5">
                                <div class="grid grid-cols-2 gap-5">
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Dari Tanggal</label><input type="date" name="start_date" required class="form-input-admin"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Sampai Tanggal</label><input type="date" name="end_date" required class="form-input-admin"></div>
                                </div>
                                <div class="grid grid-cols-2 gap-5">
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Jumlah</label><input type="number" name="quota" required class="form-input-admin"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase mb-2 ml-1">Kapasitas</label><input type="number" name="capacity" required class="form-input-admin"></div>
                                </div>
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-black py-4 rounded-[1.25rem] transition-all shadow-lg shadow-red-600/20 uppercase text-xs tracking-widest">Simpan</button>
                            </div>
                        </form>
                        <form action="{{ route('admin.meetings.reset-stock') }}" method="POST" class="mt-4" onsubmit="return confirm('Reset semua stok harian ruang meeting?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full border border-red-500/30 text-red-500 text-[10px] font-black py-2 rounded-xl hover:bg-red-500 hover:text-white transition-all uppercase tracking-widest">
                                <i class="fas fa-history mr-1"></i> Reset Semua Stok Ruang Meeting
                            </button>
                        </form>
                    </div>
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
            b.classList.add('text-gray-500');
        });

        const selectedPane = document.getElementById(paneId);
        if (selectedPane) selectedPane.classList.add('active');
        btn.classList.add('active');
        btn.classList.remove('text-gray-500');
    }
</script>
@endpush
