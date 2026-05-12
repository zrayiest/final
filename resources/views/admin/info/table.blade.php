{{-- Tabel Section (Bisa Geser) --}}
<div class="table-responsive card shadow-sm">
    <table class="table table-bordered table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>Isi</th>
                <th>Status</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($all_info as $item)
            <tr>
                <td class="align-middle">{{ $item->isi }}</td>
                <td class="align-middle">
                    @if ($item->status_aktif)
                    <span class="badge bg-success">Tampil</span>
                    @else
                    <span class="badge bg-secondary">Sembunyi</span>
                    @endif
                </td>
                <td class="align-middle">
                    <button class="btn btn-sm btn-warning"
                        onclick="btnEdit('{{ $item->id }}', '{{ $item->isi }}', '{{ $item->status_aktif }}')">
                        Edit
                    </button>

                    <form action="{{ route('info.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $all_info->links() }}
</div>