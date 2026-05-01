@if($res->status == 'pending')
    <form action="{{ route('admin.reservations.status', [$res->id, 'confirmed']) }}" method="POST" style="display:inline;">
        @csrf @method('PATCH')
        <button class="btn-action" style="background: #e8f5e9; color: green; border-color: green;">Accept</button>
    </form>
    <form action="{{ route('admin.reservations.status', [$res->id, 'rejected']) }}" method="POST" style="display:inline;">
        @csrf @method('PATCH')
        <button class="btn-action" style="background: #ffebee; color: red; border-color: red;">Reject</button>
    </form>
@elseif($res->status == 'canceled')
    <form action="{{ route('admin.reservations.status', [$res->id, 'canceled']) }}" method="POST">
        @csrf @method('PATCH')
        <button class="btn-action" style="background: black; color: white;">Konfirmasi Pembatalan</button>
    </form>
@else
    <span style="color: #999; font-size: 11px;">Selesai Diproses</span>
@endif
