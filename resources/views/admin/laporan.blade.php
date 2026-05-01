@extends('layouts.admin')

@section('title', 'Laporan')
@section('header_title', 'Laporan')
@section('header_subtitle', 'Laporan dan Cetak data Reservasi.')

@push('styles')
<style>
    @media screen {
        .print-only { display: none !important; }
    }

    @media print {
        @page { size: A4 portrait; margin: 20mm; }

        body {
            background: white !important;
            color: black !important;
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            padding: 0;
            margin: 0;
        }
        .sidebar, header, .no-print, button, form, #theme-toggle { display: none !important; }

        main {
            display: block !important;
            height: auto !important;
            overflow: visible !important;
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
            width: 100% !important;
            box-shadow: none !important;
            border: none !important;
        }

        .p-4, .sm\:p-8 { padding: 0 !important; }

        .print-only {
            display: block !important;
            text-align: center;
            margin-bottom: 25px;
        }
        .kop-surat-title { font-size: 24pt; font-weight: bold; margin: 0; text-transform: uppercase; color: black !important; }
        .kop-surat-subtitle { font-size: 12pt; margin: 5px 0 15px 0; color: black !important; }
        .kop-surat-line { border-bottom: 3px solid black; border-top: 1px solid black; height: 2px; margin-bottom: 20px; }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; page-break-inside: auto; }
        tr { page-break-inside: avoid; page-break-after: auto; }
        thead { display: table-header-group; }
        tfoot { display: table-footer-group; }
        th, td { border: 1px solid black !important; padding: 8px; text-align: left; font-size: 11pt; color: black !important; vertical-align: top; }
        th { background-color: #e2e8f0 !important; -webkit-print-color-adjust: exact; font-weight: bold; text-align: center;}
        * { text-shadow: none !important; box-shadow: none !important; }
        .signature-box { margin-top: 50px; text-align: right; width: 100%; page-break-inside: avoid; }
    }
</style>
@endpush

@section('content')
<div class="p-4 sm:p-8 fade-in">

    <div class="flex justify-end mb-6 no-print">
        <button onclick="window.print()" class="bg-gray-900 dark:bg-gray-800 hover:bg-red-600 dark:hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-lg transition duration-200 shadow-md flex items-center gap-2 group border dark:border-gray-700">
            <i class="fas fa-print group-hover:animate-bounce"></i> Print Laporan
        </button>
    </div>

    <div class="print-only">
        <h1 class="kop-surat-title">BATAM 1 HOTEL</h1>
        <p class="kop-surat-subtitle">Jl. Komp. Bumi Indah, Lubuk Baja Kota, Kec. Lubuk Baja, Kota Batam, Kepulauan Riau 29432</p>
        <div class="kop-surat-line"></div>
        <h3 style="text-align: center; font-weight: bold; font-size: 14pt; margin-bottom: 20px; color: black;">
            LAPORAN RESERVASI
            @if(request('bulan'))
                <br><span style="font-size: 12pt; font-weight: normal;">Periode: {{ date('F Y', mktime(0, 0, 0, request('bulan'), 1)) }}</span>
            @endif
        </h3>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 mb-8 no-print flex flex-col sm:flex-row justify-between items-center gap-4 transition-colors">
        <form action="{{ route('admin.laporan') }}" method="GET" class="flex flex-wrap items-center gap-4">
    <div class="flex items-center gap-2">
        <span class="text-[10px] font-black uppercase text-gray-400">Harian:</span>
        <input type="date" name="date" value="{{ request('date') }}"
               onchange="this.form.submit()"
               class="bg-gray-100 dark:bg-gray-700 border-none rounded-xl text-xs font-bold text-gray-700 dark:text-white focus:ring-2 focus:ring-red-500">
    </div>

    <div class="flex items-center gap-2">
        <span class="text-[10px] font-black uppercase text-gray-400">Bulanan:</span>
        <select name="month" onchange="this.form.submit()"
                class="bg-gray-100 dark:bg-gray-700 border-none rounded-xl text-xs font-bold text-gray-700 dark:text-white focus:ring-2 focus:ring-red-500 cursor-pointer">
            <option value="all">Semua Bulan</option>
            @foreach(range(1, 12) as $m)
                <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                    {{ Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                </option>
            @endforeach
        </select>
    </div>

    @if(request('date') || request('month'))
        <a href="{{ route('admin.laporan') }}" class="text-xs font-bold text-red-600 hover:underline">
            <i class="fas fa-times-circle"></i> Tutup
        </a>
    @endif
</form>

        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800/50 px-5 py-2 rounded-xl text-green-800 dark:text-green-400 text-sm font-bold flex gap-4 w-full sm:w-auto justify-center transition-colors">
            <span><i class="fas fa-file-invoice mr-1"></i> {{ $laporan->count() }} Reservasi</span>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-colors">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700 transition-colors">
                    <tr>
                        <th class="px-4 py-3 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase text-center w-12">No</th>
                        <th class="px-4 py-3 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase">Waktu</th>
                        <th class="px-4 py-3 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase">Nama Tamu dan Note</th>
                        <th class="px-4 py-3 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase">Jenis Reservasi</th>
                        <th class="px-4 py-3 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase">Kedatangan</th>
                        <th class="px-4 py-3 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($laporan as $key => $res)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors align-top">
                        <td class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">{{ $key + 1 }}</td>
                        <td class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-300">
                            {{ $res->created_at->timezone('Asia/Jakarta')->format('d M Y') }}<br>
                            <span class="text-xs text-gray-400 dark:text-gray-500 font-normal">{{ $res->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</span>
                        </td>
                        <td class="px-4 py-3 font-bold text-gray-800 dark:text-gray-200">
                            {{ $res->user->name ?? 'Guest' }}

                            @if($res->note)
                                <div class="mt-1.5 text-xs text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-900 p-2 rounded-md border border-gray-200 dark:border-gray-700 font-normal no-print max-w-[200px] whitespace-normal">
                                    <i class="fas fa-comment-dots mr-1"></i> "{{ $res->note }}"
                                </div>
                                <div class="print-only mt-1" style="font-size: 10pt; font-weight: normal; font-style: italic; color: #444;">
                                    Catatan: "{{ $res->note }}"
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300 capitalize">
                            @if($res->reservation_type == 'kamar') <i class="fas fa-bed text-red-500 dark:text-red-400 w-5"></i>
                            @elseif($res->reservation_type == 'meja_restoran') <i class="fas fa-utensils text-orange-500 dark:text-orange-400 w-5"></i>
                            @else <i class="fas fa-handshake text-blue-500 dark:text-blue-400 w-5"></i>
                            @endif
                            {{ str_replace('_', ' ', $res->reservation_type) }}
                        </td>
                        <td class="px-4 py-3 text-xs font-semibold text-gray-600 dark:text-gray-400">
                            {{ date('d/m/y', strtotime($res->start_time)) }} <span class="text-gray-400 dark:text-gray-600 mx-1">s/d</span> {{ date('d/m/y', strtotime($res->end_time)) }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($res->status == 'confirmed')
                                <span class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-[10px] font-bold px-2.5 py-1 rounded-md border border-green-200 dark:border-green-800 uppercase no-print">Diterima</span>
                                <span class="print-only" style="color: green; font-weight: bold;">DITERIMA</span>
                            @elseif($res->status == 'rejected')
                                <span class="bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 text-[10px] font-bold px-2.5 py-1 rounded-md border border-red-200 dark:border-red-800 uppercase no-print">Ditolak</span>
                                <span class="print-only" style="color: red; font-weight: bold;">DITOLAK</span>
                            @else
                                <span class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-[10px] font-bold px-2.5 py-1 rounded-md border border-gray-300 dark:border-gray-600 uppercase no-print">Cancel</span>
                                <span class="print-only" style="color: gray; font-weight: bold;">CANCEL</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-400 dark:text-gray-500">
                            <i class="fas fa-folder-open text-4xl mb-3 text-gray-300 dark:text-gray-600"></i>
                            <p>Tidak ada data laporan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

            <div class="hidden print:flex justify-between mt-2 pt-2 border-t border-black text-[10px]">
        <span>Dicetak oleh: {{ Auth::user()->name ?? 'Admin Batam 1 Hotel' }}</span>
        <span>Waktu Cetak: {{ \Carbon\Carbon::now()->format('d M Y H:i:s') }} WIB</span>
    </div>

    <div class="print-only signature-box">
        <p style="margin-bottom: 70px;">Batam, {{ date('d F Y') }}<br>Mengetahui,</p>
        <p style="font-weight: bold; text-decoration: underline; margin-bottom: 0;">Receptionist</p>
        <p style="margin-top: 5px;">Batam 1 Hotel</p>
    </div>

</div>
@endsection
