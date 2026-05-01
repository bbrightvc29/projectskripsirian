@extends('layouts.tamu')

@section('title', 'Riwayat Reservasi')
@section('header_title', 'Riwayat Reservasi')
@section('header_subtitle', 'Pantau status Reservasi dan kelola Reservasi Kamu di sini.')

@push('styles')
<style>
    .table-container { overflow-x: auto; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
    table { border-collapse: separate; border-spacing: 0; width: 100%; }
    th { background-color: #f8fafc; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; color: #64748b; padding: 1rem; border-bottom: 1px solid #e2e8f0; transition: all 0.3s ease;}
    .dark th { background-color: #1f2937; color: #9ca3af; border-bottom-color: #374151; }
    td { padding: 1rem; border-bottom: 1px solid #f1f5f9; background-color: #ffffff; vertical-align: middle; transition: all 0.3s ease;}
    .dark td { background-color: #111827; border-bottom-color: #1f2937; color: #d1d5db; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background-color: #f8fafc; }
    .dark tr:hover td { background-color: #1f2937; }
    .badge { padding: 0.35rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 700; display: inline-flex; align-items: center; gap: 0.375rem; white-space: nowrap; }
    .badge-pending { background-color: #fef3c7; color: #d97706; border: 1px solid #fde68a; }
    .dark .badge-pending { background-color: rgba(217, 119, 6, 0.2); border-color: rgba(217, 119, 6, 0.3); color: #fcd34d; }
    .badge-confirmed { background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .dark .badge-confirmed { background-color: rgba(21, 128, 61, 0.2); border-color: rgba(21, 128, 61, 0.3); color: #86efac; }
    .badge-canceled { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
    .dark .badge-canceled { background-color: rgba(185, 28, 28, 0.2); border-color: rgba(185, 28, 28, 0.3); color: #fca5a5; }
</style>
@endpush

@section('content')
<div class="p-4 sm:p-8 fade-in">

    @if(session('success'))
        <div class="bg-green-50 dark:bg-gray-800 border-l-4 border-green-500 p-4 rounded-r-lg mb-6 shadow-sm flex items-start gap-3">
            <i class="fas fa-check-circle text-green-500 mt-1 text-lg"></i>
            <div>
                <p class="font-bold text-green-800 dark:text-green-400">Berhasil</p>
                <p class="text-sm text-green-600 dark:text-green-300">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 dark:bg-gray-800 border-l-4 border-red-500 p-4 rounded-r-lg mb-6 shadow-sm flex items-start gap-3">
            <i class="fas fa-exclamation-triangle text-red-500 mt-1 text-lg"></i>
            <div>
                <p class="font-bold text-red-800 dark:text-red-400">Peringatan</p>
                <p class="text-sm text-red-600 dark:text-red-300">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    @php
        $groupedReservations = [];

        if(isset($reservations) && count($reservations) > 0) {
            foreach($reservations as $res) {
                $namaItem = '-';
                $kategoriKamar = 'Umum';
                if($res->reservation_type == 'kamar') {
                    $item = \App\Models\Room::find($res->item_id);
                    if($item) {
                        $namaItem = $item->room_type;
                        $kategoriKamar = $item->room_type;
                    } else {
                        $namaItem = 'Kamar (Terhapus)';
                    }
                } elseif($res->reservation_type == 'meja_restoran') {
                    $namaItem = 'Meja Restoran';
                } elseif($res->reservation_type == 'ruang_meeting') {
                    $item = \App\Models\MeetingRoom::find($res->item_id);
                    $namaItem = $item ? $item->room_name : 'Meeting Room (Terhapus)';
                }
                $orderTime = $res->created_at->format('Y-m-d H:i');
                $noteText = $res->note ? $res->note : '';
                $key = $orderTime . '|' . $res->reservation_type . '|' . $namaItem . '|' . $res->start_time . '|' . $res->end_time . '|' . $res->status . '|' . $noteText;

                if(!isset($groupedReservations[$key])) {
                    $groupedReservations[$key] = [
                        'first_id' => $res->id,
                        'order_date' => $res->created_at,
                        'type' => $res->reservation_type,
                        'detail' => $namaItem,
                        'start' => $res->start_time,
                        'end' => $res->end_time,
                        'status' => $res->status,
                        'note' => $res->note,
                        'count' => 0,
                        'all_ids' => []
                    ];
                }

                $groupedReservations[$key]['count']++;
                $groupedReservations[$key]['all_ids'][] = $res->id;
            }
        }
    @endphp

    <div class="table-container bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
        <table class="w-full text-left">
            <thead>
                <tr>
                    <th class="w-1/6">Tanggal Reservasi</th>
                    <th class="w-1/4">Jenis Reservasi</th>
                    <th class="text-center">Total Reservasi</th>
                    <th class="w-1/4">Lama Menginap</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Konfirmasi</th>
                </tr>
            </thead>
            <tbody>
                @if(count($groupedReservations) > 0)
                    @foreach($groupedReservations as $group)
                        @php
                            $iconLayanan = '';
                            $badgeColor = '';
                            if($group['type'] == 'kamar') {
                                $iconLayanan = 'fa-bed text-red-500';
                                $badgeColor = 'bg-red-50 text-red-600 border-red-100 dark:bg-red-900/30 dark:border-red-800 dark:text-red-400';
                            } elseif($group['type'] == 'meja_restoran') {
                                $iconLayanan = 'fa-utensils text-orange-500';
                                $badgeColor = 'bg-orange-50 text-orange-600 border-orange-100 dark:bg-orange-900/30 dark:border-orange-800 dark:text-orange-400';
                            } elseif($group['type'] == 'ruang_meeting') {
                                $iconLayanan = 'fa-handshake text-blue-500';
                                $badgeColor = 'bg-blue-50 text-blue-600 border-blue-100 dark:bg-blue-900/30 dark:border-blue-800 dark:text-blue-400';
                            }
                        @endphp
                    <tr class="align-top">
                        <td>
                            <p class="text-sm font-bold text-gray-800 dark:text-gray-200">{{ $group['order_date']->timezone('Asia/Jakarta')->format('d M Y') }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $group['order_date']->timezone('Asia/Jakarta')->format('H:i') }} WIB</p>
                        </td>

                        <td>
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-10 h-10 rounded-xl bg-gray-50 dark:bg-gray-800 flex items-center justify-center border border-gray-100 dark:border-gray-700 shrink-0">
                                    <i class="fas {{ $iconLayanan }} text-lg"></i>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-xs font-black uppercase tracking-widest text-gray-400">{{ str_replace('_', ' ', $group['type']) }}</span>
                                    <span class="text-sm font-bold text-gray-800 dark:text-gray-200">{{ $group['detail'] }}</span>
                                </div>
                            </div>
                            @if($group['note'])
                                <div class="mt-2 text-xs text-gray-600 dark:text-gray-400 bg-gray-50 dark:bg-gray-800/50 p-2.5 rounded-lg border border-gray-200 dark:border-gray-700 inline-block w-full whitespace-normal leading-snug">
                                    <span class="font-bold block mb-0.5 text-[10px] uppercase tracking-wider text-gray-400">Catatan:</span>
                                    <i class="fas fa-comment-dots text-gray-400 mr-1"></i> "{{ $group['note'] }}"
                                </div>
                            @endif
                        </td>

                        <td class="text-center">
                            <span class="font-black text-xl text-gray-900 dark:text-white">{{ $group['count'] }} <span class="text-[10px] text-gray-400 tracking-widest uppercase">Unit</span></span>
                        </td>

                        <td>
                            <div class="flex flex-col text-sm mt-1">
                                <span class="text-green-600 dark:text-green-400 font-semibold"><i class="fas fa-sign-in-alt w-4 text-center"></i> {{ date('d M Y', strtotime($group['start'])) }}</span>
                                <span class="text-red-500 dark:text-red-400 font-semibold mt-1"><i class="fas fa-sign-out-alt w-4 text-center"></i> {{ date('d M Y', strtotime($group['end'])) }}</span>
                            </div>
                        </td>

                        <td class="text-center">
                            @if($group['status'] == 'pending')
                                <span class="badge badge-pending mt-1"><i class="fas fa-clock"></i> Pending</span>
                            @elseif($group['status'] == 'confirmed')
                                <span class="badge badge-confirmed mt-1"><i class="fas fa-check-circle"></i> Diterima</span>
                            @else
                                <span class="badge badge-canceled mt-1"><i class="fas fa-times-circle"></i> Cancel</span>
                            @endif
                        </td>

                        <td class="text-center">
                            @if($group['status'] == 'pending' || $group['status'] == 'confirmed')
                                <form action="{{ route('tamu.reservasi.cancel', $group['first_id']) }}" method="POST" onsubmit="return confirm('Membatalkan reservasi ini akan membatalkan seluruh {{ $group['count'] }} unit yang tergabung dalam reservasi ini. Anda yakin?')">
                                    @csrf
                                    @method('PATCH')
                                    @foreach($group['all_ids'] as $id)
                                        <input type="hidden" name="mass_cancel_ids[]" value="{{ $id }}">
                                    @endforeach

                                    <button type="submit" class="text-xs bg-white dark:bg-gray-800 border border-red-200 dark:border-red-900/50 text-red-600 dark:text-red-400 font-bold py-2 px-3 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/30 transition shadow-sm w-full mt-1">
                                        <i class="fas fa-times mr-1"></i> Cancel
                                    </button>
                                </form>
                            @elseif($group['status'] == 'canceled')
                                <span class="text-xs text-gray-400 dark:text-gray-500 font-medium italic block mt-2">Oleh Tamu</span>
                            @else
                                <span class="text-xs text-red-500 dark:text-red-400 font-bold italic block mt-2">Ditolak Hotel</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" class="p-10 text-center bg-white dark:bg-gray-800">
                            <div class="flex flex-col items-center justify-center text-gray-400 dark:text-gray-500">
                                <i class="fas fa-folder-open text-5xl mb-3 text-gray-300 dark:text-gray-600"></i>
                                <p class="text-lg font-medium text-gray-600 dark:text-gray-300">Belum ada riwayat Reservasi</p>
                                <p class="text-sm mt-1 mb-4">Mulai rencanakan penginapan atau acara kamu bersama kami.</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
