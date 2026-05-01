<form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus email ini secara permanen?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="w-10 h-10 rounded-xl bg-red-50 dark:bg-red-900/30 text-red-600 hover:bg-red-600 hover:text-white transition-all flex items-center justify-center">
        <i class="fas fa-trash-alt"></i>
    </button>
</form>
