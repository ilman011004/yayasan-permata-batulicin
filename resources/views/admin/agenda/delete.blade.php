<form action="{{ route('admin.agenda.destroy', $agenda) }}"
      method="POST"
      class="d-inline"
      onsubmit="return confirm('Yakin ingin menghapus agenda ini?')">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-danger">
        <i class="bi bi-trash"></i>
    </button>
</form>
