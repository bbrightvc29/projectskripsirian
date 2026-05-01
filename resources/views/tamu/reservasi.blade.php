@extends('layouts.tamu')

@section('title', 'Reservasi')
@section('header_title', 'Form Reservasi')
@section('header_subtitle', 'Tentukan Tanggal terlebih dahulu, lalu pilih fasilitas yang tersedia.')

@push('styles')
<style>
    .date-picker-custom::-webkit-calendar-picker-indicator { background-color: transparent; padding: 5px; cursor: pointer; border-radius: 3px; }
    .dark .date-picker-custom::-webkit-calendar-picker-indicator { filter: invert(1); }
    .card-item { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
    .card-item:hover { transform: translateY(-8px); }
    .item-disabled { opacity: 0.5; cursor: not-allowed; filter: grayscale(1); pointer-events: none; }
</style>
@endpush

@section('content')
<div class="p-6 sm:p-10 fade-in max-w-7xl 2xl:max-w-[90%] mx-auto w-full">
    @if(session('error'))
        <div class="bg-red-50 dark:bg-gray-800 border-l-4 border-red-500 p-5 rounded-2xl mb-8 shadow-sm flex items-center gap-4">
            <div class="bg-red-100 dark:bg-red-900/30 p-4 rounded-full"><i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i></div>
            <div>
                <p class="font-bold text-red-800 dark:text-red-400 text-lg">Reservasi Gagal</p>
                <p class="text-base text-red-600 dark:text-red-300">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <div id="js-error-msg" class="hidden bg-orange-50 dark:bg-orange-900/20 border-l-4 border-orange-500 p-5 rounded-2xl mb-8 shadow-sm flex items-center gap-4">
        <div class="bg-orange-100 dark:bg-orange-900/30 p-4 rounded-full"><i class="fas fa-history text-orange-600 text-2xl"></i></div>
        <div>
            <p class="font-bold text-orange-800 dark:text-orange-400 text-lg">Tanggal Tidak Valid</p>
            <p class="text-base text-orange-600 dark:text-orange-300">Check-out harus minimal 1 hari setelah Check-in.</p>
        </div>
    </div>

    <form action="{{ route('tamu.reservasi.store') }}" method="POST" id="bookingForm">
        @csrf
        <input type="hidden" name="reservation_type" value="{{ $tipeDb ?? 'kamar' }}">

        {{-- FORM RESERVASI KAMAR --}}
        @if($jenis == 'kamar')
        <div class="flex flex-col lg:flex-row gap-10 mb-16 items-start">
            <div class="w-full lg:w-[28rem] xl:w-[32rem] flex flex-col gap-6 shrink-0 order-2 lg:order-1 lg:sticky lg:top-8">
                <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl border border-gray-100 dark:border-gray-700 p-10 transition-colors">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-8 flex items-center gap-3">
                        <span class="bg-red-600 text-white w-10 h-10 rounded-full flex items-center justify-center text-lg shadow-md">1</span>
                        Input Data
                    </h2>

                    <div class="space-y-6">
                        <div class="relative">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Tanggal Check-in</label>
                            <div class="flex items-center border-2 border-gray-100 dark:border-gray-700 rounded-2xl px-6 py-5 focus-within:border-red-500 transition-all bg-gray-50 dark:bg-gray-900 shadow-inner">
                                <i class="fas fa-calendar-alt text-red-500 mr-4 text-xl"></i>
                                <input type="date" id="start_date" name="start_time" class="w-full bg-transparent outline-none text-gray-900 dark:text-white font-black text-lg date-picker-custom" required min="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <div class="relative">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Tanggal Check-out</label>
                            <div class="flex items-center border-2 border-gray-100 dark:border-gray-700 rounded-2xl px-6 py-5 focus-within:border-red-500 transition-all bg-gray-50 dark:bg-gray-900 shadow-inner">
                                <i class="fas fa-calendar-check text-red-500 mr-4 text-xl"></i>
                                <input type="date" id="end_date" name="end_time" class="w-full bg-transparent outline-none text-gray-900 dark:text-white font-black text-lg date-picker-custom" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            </div>
                        </div>

                        <div class="relative">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Catatan (Opsional)</label>
                            <div class="flex items-start border-2 border-gray-100 dark:border-gray-700 rounded-2xl px-6 py-4 focus-within:border-red-500 transition-all bg-gray-50 dark:bg-gray-900 shadow-inner">
                                <textarea name="note" rows="3" class="w-full bg-transparent outline-none text-gray-900 dark:text-white font-medium text-sm resize-none"></textarea>
                            </div>
                        </div>

                        <div class="relative pt-2">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Total Kamar</label>
                            <div class="flex items-center border-2 border-gray-100 dark:border-gray-700 rounded-2xl px-6 py-5 bg-gray-100/50 dark:bg-gray-900">
                                <i class="fas fa-bed text-gray-500 mr-4 text-xl"></i>
                                <input type="number" id="quantity_input" name="quantity" class="w-full bg-transparent outline-none text-gray-900 dark:text-white font-black text-2xl" required min="1" value="1">
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gray-900 dark:bg-red-600 hover:bg-red-700 text-white py-6 px-8 rounded-[2.5rem] shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col items-center justify-center group" id="btnSubmit">
                    <span class="flex items-center gap-3 font-black text-xl mb-1"><i class="fas fa-check-circle"></i> Reservasi</span>
                </button>
            </div>

            <div class="flex-1 order-1 lg:order-2 w-full">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="bg-red-600 text-white w-10 h-10 rounded-full flex items-center justify-center text-lg shadow-md">2</span>
                        Pilih Tipe Kamar
                    </div>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative min-h-[400px]" id="items-container">
                    <div id="closed-msg" class="absolute inset-0 z-20 bg-white/80 dark:bg-gray-900/80 backdrop-blur-sm rounded-[2.5rem] flex flex-col items-center justify-center border-2 border-dashed border-gray-300 dark:border-gray-700">
                        <div class="w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4 text-gray-400">
                            <i class="far fa-calendar-alt text-3xl"></i>
                        </div>
                        <h3 class="font-bold text-xl text-gray-600 dark:text-gray-300">Pilih Tanggal Dahulu</h3>
                        <p class="text-sm text-gray-500">Silakan tentukan tanggal untuk melihat ketersediaan.</p>
                    </div>

                    @foreach($items as $item)
                        <label class="cursor-pointer relative group card-item" id="item-card-{{ $item->id }}">
                            <input type="radio" name="item_id" value="{{ $item->id }}" class="peer sr-only check-input" required>

                            <div class="h-full border-2 border-gray-200 dark:border-gray-700 rounded-[2.5rem] bg-white dark:bg-gray-800 p-8 hover:border-red-300 dark:hover:border-red-500 transition-all peer-checked:border-red-500 dark:peer-checked:border-red-500 peer-checked:bg-red-50/50 dark:peer-checked:bg-red-900/10 peer-checked:shadow-2xl relative overflow-hidden">
                                <div class="absolute top-6 right-6 opacity-0 peer-checked:opacity-100 transition-opacity">
                                    <i class="fas fa-check-circle text-red-600 text-3xl"></i>
                                </div>

                                <div class="w-14 h-14 bg-red-50 dark:bg-red-900/20 text-red-600 rounded-2xl flex items-center justify-center text-2xl mb-5"><i class="fas fa-bed"></i></div>
                                <h4 class="font-black text-gray-900 dark:text-white text-2xl mb-1">{{ $item->room_type }}</h4>
                                <p class="price-display text-red-600 dark:text-red-400 font-black text-xl mb-4">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}<span class="text-xs text-gray-400 ml-1">/malam</span>
                                </p>
                                <div id="stok-{{ Str::slug($item->room_type) }}" data-room-type="{{ $item->room_type }}" class="stok-display text-[10px] font-black uppercase tracking-widest text-gray-400 bg-gray-100 dark:bg-gray-900 px-3 py-1.5 rounded-lg inline-block">
                                    Menunggu Tanggal...
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>


        {{-- FORM RESERVASI MEJA RESTORAN --}}
        @elseif($jenis == 'meja')
        <div class="flex flex-col lg:flex-row gap-10 mb-16 items-start">
            <div class="w-full lg:w-[28rem] xl:w-[32rem] flex flex-col gap-6 shrink-0 order-2 lg:order-1 lg:sticky lg:top-8">
                <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl border border-gray-100 dark:border-gray-700 p-10 transition-colors">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-8 flex items-center gap-3">
                        <span class="bg-orange-500 text-white w-10 h-10 rounded-full flex items-center justify-center text-lg shadow-md">1</span>
                        Input Data
                    </h2>

                    <div class="space-y-6">
                        <div class="relative">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Tanggal Check-in</label>
                            <div class="flex items-center border-2 border-gray-100 dark:border-gray-700 rounded-2xl px-6 py-5 focus-within:border-orange-500 transition-all bg-gray-50 dark:bg-gray-900 shadow-inner">
                                <i class="fas fa-calendar-alt text-orange-500 mr-4 text-xl"></i>
                                <input type="date" id="start_date" name="start_time" class="w-full bg-transparent outline-none text-gray-900 dark:text-white font-black text-lg date-picker-custom" required min="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <input type="hidden" name="end_time" id="end_date_hidden">

                        <div class="relative">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Catatan (Opsional)</label>
                            <div class="flex items-start border-2 border-gray-100 dark:border-gray-700 rounded-2xl px-6 py-4 focus-within:border-orange-500 transition-all bg-gray-50 dark:bg-gray-900 shadow-inner">
                                <textarea name="note" rows="3" class="w-full bg-transparent outline-none text-gray-900 dark:text-white font-medium text-sm resize-none"></textarea>
                            </div>
                        </div>

                        <div class="relative pt-2">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Total Meja</label>
                            <div class="flex items-center border-2 border-gray-100 dark:border-gray-700 rounded-2xl px-6 py-5 bg-gray-100/50 dark:bg-gray-900">
                                <i class="fas fa-utensils text-gray-500 mr-4 text-xl"></i>
                                <input type="number" id="quantity_input" name="quantity" class="w-full bg-transparent outline-none text-gray-900 dark:text-white font-black text-2xl" readonly required min="1" value="0">
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gray-900 dark:bg-orange-600 hover:bg-orange-700 text-white py-6 px-8 rounded-[2.5rem] shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col items-center justify-center group" id="btnSubmit">
                    <span class="flex items-center gap-3 font-black text-xl mb-1"><i class="fas fa-check-circle"></i> Reservasi</span>
                </button>
            </div>

            <div class="flex-1 order-1 lg:order-2 w-full">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="bg-orange-500 text-white w-10 h-10 rounded-full flex items-center justify-center text-lg shadow-md">2</span>
                        Pilih Meja Restoran
                    </div>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative min-h-[400px]" id="items-container">
                    <div id="closed-msg" class="absolute inset-0 z-20 bg-white/80 dark:bg-gray-900/80 backdrop-blur-sm rounded-[2.5rem] flex flex-col items-center justify-center border-2 border-dashed border-gray-300 dark:border-gray-700">
                        <div class="w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4 text-gray-400">
                            <i class="far fa-calendar-alt text-3xl"></i>
                        </div>
                        <h3 class="font-bold text-xl text-gray-600 dark:text-gray-300">Pilih Tanggal Dahulu</h3>
                        <p class="text-sm text-gray-500">Silakan tentukan tanggal untuk melihat ketersediaan.</p>
                    </div>

                    @foreach($items as $item)
                        <label class="cursor-pointer relative group card-item" id="item-card-{{ $item->id }}">
                            <input type="checkbox" name="item_ids[]" value="{{ $item->id }}" class="peer sr-only item-checkbox check-input" onchange="updateQty()">

                            <div class="h-full border-2 border-gray-200 dark:border-gray-700 rounded-[2.5rem] bg-white dark:bg-gray-800 p-8 hover:border-orange-300 dark:hover:border-orange-500 transition-all peer-checked:border-orange-500 dark:peer-checked:border-orange-500 peer-checked:bg-orange-50/50 dark:peer-checked:bg-orange-900/10 peer-checked:shadow-2xl relative overflow-hidden">
                                <div class="absolute top-6 right-6 opacity-0 peer-checked:opacity-100 transition-opacity">
                                    <i class="fas fa-check-circle text-orange-500 text-3xl"></i>
                                </div>

                                <div class="w-14 h-14 bg-orange-50 dark:bg-orange-900/20 text-orange-500 rounded-2xl flex items-center justify-center text-2xl mb-5"><i class="fas fa-utensils"></i></div>
                                <h4 class="font-black text-gray-900 dark:text-white text-2xl mb-2">Meja {{ $item->table_number }}</h4>
                                <div class="text-xs font-bold text-gray-500 uppercase tracking-tighter"><i class="fas fa-users mr-1 text-orange-400"></i> Kapasitas: {{ $item->capacity }} Orang</div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>


        {{-- FORM RESERVASI RUANG MEETING --}}
        @elseif($jenis == 'meeting')
        <div class="flex flex-col lg:flex-row gap-10 mb-16 items-start">
            <div class="w-full lg:w-[28rem] xl:w-[32rem] flex flex-col gap-6 shrink-0 order-2 lg:order-1 lg:sticky lg:top-8">
                <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl border border-gray-100 dark:border-gray-700 p-10 transition-colors">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-8 flex items-center gap-3">
                        <span class="bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center text-lg shadow-md">1</span>
                        Input Data
                    </h2>

                    <div class="space-y-6">
                        <div class="relative">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Tanggal Check-in</label>
                            <div class="flex items-center border-2 border-gray-100 dark:border-gray-700 rounded-2xl px-6 py-5 focus-within:border-blue-500 transition-all bg-gray-50 dark:bg-gray-900 shadow-inner">
                                <i class="fas fa-calendar-alt text-blue-500 mr-4 text-xl"></i>
                                <input type="date" id="start_date" name="start_time" class="w-full bg-transparent outline-none text-gray-900 dark:text-white font-black text-lg date-picker-custom" required min="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <input type="hidden" name="end_time" id="end_date_hidden">

                        <div class="relative">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Catatan (Opsional)</label>
                            <div class="flex items-start border-2 border-gray-100 dark:border-gray-700 rounded-2xl px-6 py-4 focus-within:border-blue-500 transition-all bg-gray-50 dark:bg-gray-900 shadow-inner">
                                <textarea name="note" rows="3" placeholder="Contoh: Proyektor, Susunan Kursi..." class="w-full bg-transparent outline-none text-gray-900 dark:text-white font-medium text-sm resize-none"></textarea>
                            </div>
                        </div>

                        <div class="relative pt-2">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Total Ruangan</label>
                            <div class="flex items-center border-2 border-gray-100 dark:border-gray-700 rounded-2xl px-6 py-5 bg-gray-100/50 dark:bg-gray-900">
                                <i class="fas fa-handshake text-gray-500 mr-4 text-xl"></i>
                                <input type="number" id="quantity_input" name="quantity" class="w-full bg-transparent outline-none text-gray-900 dark:text-white font-black text-2xl" readonly required min="1" value="0">
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gray-900 dark:bg-blue-600 hover:bg-blue-700 text-white py-6 px-8 rounded-[2.5rem] shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col items-center justify-center group" id="btnSubmit">
                    <span class="flex items-center gap-3 font-black text-xl mb-1"><i class="fas fa-check-circle"></i> Reservasi</span>
                </button>
            </div>

            <div class="flex-1 order-1 lg:order-2 w-full">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center text-lg shadow-md">2</span>
                        Pilih Ruang Meeting
                    </div>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative min-h-[400px]" id="items-container">
                    <div id="closed-msg" class="absolute inset-0 z-20 bg-white/80 dark:bg-gray-900/80 backdrop-blur-sm rounded-[2.5rem] flex flex-col items-center justify-center border-2 border-dashed border-gray-300 dark:border-gray-700">
                        <div class="w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4 text-gray-400">
                            <i class="far fa-calendar-alt text-3xl"></i>
                        </div>
                        <h3 class="font-bold text-xl text-gray-600 dark:text-gray-300">Pilih Tanggal Dahulu</h3>
                        <p class="text-sm text-gray-500">Silakan tentukan tanggal untuk melihat ketersediaan.</p>
                    </div>

                    @foreach($items as $item)
                        <label class="cursor-pointer relative group card-item" id="item-card-{{ $item->id }}">
                            <input type="checkbox" name="item_ids[]" value="{{ $item->id }}" class="peer sr-only item-checkbox check-input" onchange="updateQty()">

                            <div class="h-full border-2 border-gray-200 dark:border-gray-700 rounded-[2.5rem] bg-white dark:bg-gray-800 p-8 hover:border-blue-300 dark:hover:border-blue-500 transition-all peer-checked:border-blue-500 dark:peer-checked:border-blue-500 peer-checked:bg-blue-50/50 dark:peer-checked:bg-blue-900/10 peer-checked:shadow-2xl relative overflow-hidden">
                                <div class="absolute top-6 right-6 opacity-0 peer-checked:opacity-100 transition-opacity">
                                    <i class="fas fa-check-circle text-blue-600 text-3xl"></i>
                                </div>

                                <div class="w-14 h-14 bg-blue-50 dark:bg-blue-900/20 text-blue-600 rounded-2xl flex items-center justify-center text-2xl mb-5"><i class="fas fa-handshake"></i></div>
                                <h4 class="font-black text-gray-900 dark:text-white text-2xl mb-1">{{ $item->room_name }}</h4>
                                <p class="price-display text-blue-600 dark:text-blue-400 font-black text-xl mb-4">
                                    Rp {{ number_format($item->price_per_hour, 0, ',', '.') }}<span class="text-xs text-gray-400 ml-1">/jam</span>
                                </p>
                                <div class="text-xs font-bold text-gray-500 uppercase tracking-tighter"><i class="fas fa-users mr-1 text-blue-400"></i> Kapasitas: {{ $item->capacity }} Orang</div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

    </form>
</div>
@endsection

@push('scripts')
<script>
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const jsErrorMsg = document.getElementById('js-error-msg');
    const closedMsgBox = document.getElementById('closed-msg');
    const btnSubmit = document.getElementById('btnSubmit');

    const formatRupiah = (number) => {
        return new Intl.NumberFormat('id-ID', { style: 'decimal' }).format(number);
    };

    // Fungsi untuk menampilkan error custom
    function showCustomError(title, desc) {
        jsErrorMsg.classList.remove('hidden');
        jsErrorMsg.innerHTML = `
            <div class="bg-orange-100 dark:bg-orange-900/30 p-4 rounded-full flex-shrink-0"><i class="fas fa-exclamation-triangle text-orange-600 text-2xl"></i></div>
            <div>
                <p class="font-bold text-orange-800 dark:text-orange-400 text-lg">${title}</p>
                <p class="text-base text-orange-600 dark:text-orange-300">${desc}</p>
            </div>`;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function validateDates() {
        if (startDateInput && endDateInput && startDateInput.value && endDateInput.value) {
            const checkin = new Date(startDateInput.value);
            const checkout = new Date(endDateInput.value);

            if (checkout <= checkin) {
                showCustomError("Tanggal Tidak Valid", "Check-out harus minimal 1 hari setelah Check-in.");
                btnSubmit.disabled = true;
                btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
                return false;
            } else {
                jsErrorMsg.classList.add('hidden');
                btnSubmit.disabled = false;
                btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                return true;
            }
        }
        return true;
    }

    if (startDateInput) {
        startDateInput.addEventListener('change', async function() {
            const selectedDate = this.value;
            const type = "{{ $jenis }}";
            const stokDisplays = document.querySelectorAll('.stok-display');

            if (!selectedDate) return;

            if (endDateInput) {
                let minCheckout = new Date(selectedDate);
                minCheckout.setDate(minCheckout.getDate() + 1);
                endDateInput.min = minCheckout.toISOString().split("T")[0];
                validateDates();
            }

            const endDateHidden = document.getElementById('end_date_hidden');
            if (endDateHidden) endDateHidden.value = selectedDate;

            closedMsgBox.classList.add('hidden');
            stokDisplays.forEach(el => el.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Mengecek...');

            try {
                const response = await fetch(`/api/cek-stok-tanggal?date=${selectedDate}&type=${type}`);
                const data = await response.json();

                // JIKA TANGGAL DITUTUP / FULL BOOKED
                if (data.is_closed) {
                    closedMsgBox.classList.remove('hidden');
                    closedMsgBox.innerHTML = `<div class="text-center p-10"><i class="fas fa-lock text-red-500 text-5xl mb-4"></i><h3 class="font-black text-2xl text-red-600">FULL BOOKED / DITUTUP</h3><p class="text-gray-500">Maaf, reservasi pada tanggal ini sudah ditutup.</p></div>`;

                    // MATIKAN TOMBOL SUBMIT SECARA PAKSA
                    btnSubmit.disabled = true;
                    btnSubmit.classList.add('opacity-50', 'cursor-not-allowed', 'grayscale');

                    // Uncheck semua pilihan jika ada
                    document.querySelectorAll('.check-input').forEach(chk => chk.checked = false);
                    updateQty();
                    return;
                } else {
                    // HIDUPKAN KEMBALI TOMBOL JIKA TANGGAL TERSEDIA
                    btnSubmit.disabled = false;
                    btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed', 'grayscale');
                }

                if (type === 'kamar') {
                    stokDisplays.forEach(el => {
                        const roomType = el.getAttribute('data-room-type');
                        const available = data[roomType] || 0;
                        const price = data['price_' + roomType];

                        // SIMPAN MAX STOK KE INPUT RADIO UNTUK VALIDASI
                        const radioInput = el.closest('.card-item').querySelector('.check-input');
                        if (radioInput) radioInput.setAttribute('data-max-stock', available);

                        if (available > 0) {
                            el.innerHTML = `<i class="fas fa-check-circle text-green-500 mr-1"></i> Tersedia ${available} Unit`;
                            el.className = "stok-display text-[10px] font-black uppercase tracking-widest text-green-600 bg-green-50 dark:bg-green-900/20 px-3 py-1.5 rounded-lg inline-block";
                            el.closest('.card-item').classList.remove('item-disabled');
                        } else {
                            el.innerHTML = `<i class="fas fa-times-circle text-red-500 mr-1"></i> Full Booked`;
                            el.className = "stok-display text-[10px] font-black uppercase tracking-widest text-red-600 bg-red-50 dark:bg-red-900/20 px-3 py-1.5 rounded-lg inline-block";
                            el.closest('.card-item').classList.add('item-disabled');
                            if(radioInput) radioInput.disabled = true; // Matikan radio button kamar yang kosong
                        }

                        if (price) {
                            const pEl = el.closest('.card-item').querySelector('.price-display');
                            if (pEl) pEl.innerHTML = `Rp ${formatRupiah(price)}<span class="text-xs text-gray-400 ml-1">/malam</span>`;
                        }
                    });
                } else {
                    const bookedIds = (data.booked_ids || []).map(id => String(id));
                    const maxQuota = parseInt(data.quota) || 0;
                    let countDisplayed = 0;

                    document.querySelectorAll('.card-item').forEach((card) => {
                        const itemId = card.id.split('-').pop();
                        const checkbox = card.querySelector('.check-input');
                        checkbox.checked = false;
                        updateQty();

                        if (bookedIds.includes(itemId)) {
                            card.classList.add('hidden');
                        } else {
                            if (countDisplayed < maxQuota) {
                                card.classList.remove('hidden');
                                countDisplayed++;
                            } else {
                                card.classList.add('hidden');
                            }
                            if (type === 'meeting' && data.price_all_meeting) {
                                const pEl = card.querySelector('.price-display');
                                if (pEl) pEl.innerHTML = `Rp ${formatRupiah(data.price_all_meeting)}<span class="text-xs text-gray-400 ml-1">/jam</span>`;
                            }
                        }
                    });

                    // JIKA SEMUA MEJA/MEETING HABIS, MATIKAN TOMBOL SUBMIT
                    if (countDisplayed === 0) {
                        closedMsgBox.classList.remove('hidden');
                        closedMsgBox.innerHTML = `<div class="text-center p-10"><i class="fas fa-calendar-times text-orange-500 text-5xl mb-4"></i><h3 class="font-black text-2xl text-orange-600">FULL BOOKED</h3><p class="text-gray-500">Maaf, fasilitas pada tanggal ini sudah FULL.</p></div>`;

                        btnSubmit.disabled = true;
                        btnSubmit.classList.add('opacity-50', 'cursor-not-allowed', 'grayscale');
                    }
                }
            } catch (e) {
                console.error("Gagal sinkron stok/harga:", e);
                document.querySelectorAll('.card-item').forEach(card => card.classList.remove('hidden'));
            }
        });
    }

    if (endDateInput) {
        endDateInput.addEventListener('change', validateDates);
    }

    function updateQty() {
        const count = document.querySelectorAll('.item-checkbox:checked').length;
        const qInput = document.getElementById('quantity_input');
        if (qInput) qInput.value = count;
    }

    // VALIDASI FINAL SAAT TOMBOL SUBMIT DITEKAN
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        if (!validateDates()) {
            e.preventDefault();
            return false;
        }

        const type = "{{ $jenis }}";
        const qtyInput = document.getElementById('quantity_input');
        const requestedQty = parseInt(qtyInput ? qtyInput.value : 0) || 0;

        // Validasi 1: Pastikan tamu sudah memilih Meja/Meeting
        if (type !== 'kamar' && requestedQty < 1) {
            e.preventDefault();
            showCustomError("Pilih Fasilitas", "Silakan centang fasilitas (Meja / Ruangan) yang tersedia terlebih dahulu.");
            return false;
        }

        // Validasi 2: Pastikan tamu sudah memilih Kamar & tidak melebihi stok
        if (type === 'kamar') {
            const selectedRoom = document.querySelector('input[name="item_id"]:checked');

            if (!selectedRoom) {
                e.preventDefault();
                showCustomError("Pilih Tipe Kamar", "Silakan klik/pilih salah satu tipe kamar yang tersedia terlebih dahulu.");
                return false;
            }

            const maxStock = parseInt(selectedRoom.getAttribute('data-max-stock')) || 0;
            if (requestedQty > maxStock) {
                e.preventDefault();
                showCustomError("Stok Tidak Cukup!", `Anda memesan <b>${requestedQty}</b> kamar, padahal tipe ini hanya tersisa <b>${maxStock}</b> kamar untuk tanggal tersebut.`);
                return false;
            }
        }
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<span class="flex items-center gap-3 font-black text-xl mb-1"><i class="fas fa-spinner fa-spin"></i> MEMPROSES...</span>';
    });
</script>
@endpush
