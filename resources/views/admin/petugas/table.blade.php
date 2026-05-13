{{-- Tabel Section (Bisa Geser) --}}
<div class="table-responsive card shadow-sm">
    <table class="table table-bordered table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>Nama Petugas</th>
                <th>Email</th>
                <th>No. Telp</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($petugas as $item)
            <tr>
                <td class="align-middle fw-bold">{{ $item->name }}</td>
                <td class="align-middle">{{ $item->email }}</td>
                <td class="align-middle">{{ $item->no_telp }}</td>
                <td class="align-middle">
                    <button class="btn btn-sm btn-warning"
                        onclick="btnEdit('{{ $item->id }}', '{{ $item->name }}', '{{ $item->email }}', '{{ $item->no_telp }}')">
                        Edit
                    </button>

                    <form action="{{ route('petugas.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $petugas->links() }}
</div>