<div class="divide-y divide-gray-50">
    @forelse($recentReservations as $res)
    <div class="p-4 flex items-center justify-between hover:bg-gray-50 transition">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                <i class="fas {{ $res->reservation_type == 'kamar' ? 'fa-bed' : 'fa-handshake' }}"></i>
            </div>
            <div>
                <div class="font-bold text-gray-900 text-sm">{{ $res->user->name }}</div>
                <div class="text-xs text-gray-500">{{ Str::headline($res->reservation_type) }}</div>
            </div>
        </div>
        <div class="text-right">
            <div class="text-xs font-bold text-gray-900">{{ date('d M Y', strtotime($res->start_time)) }}</div>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold
                {{ $res->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                {{ strtoupper($res->status) }}
            </span>
        </div>
    </div>
    @empty
    <div class="p-10 text-center text-gray-400 text-sm italic">Belum ada reservasi masuk.</div>
    @endforelse
</div>
