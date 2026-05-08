{{-- Tabel Section (Bisa Geser) --}}
<div class="table-responsive card shadow-sm">
    <table class="table table-bordered table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th style="width: 80px;">Foto</th>
                <th>Nama Sampah</th>
                <th>Harga</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($all_sampah as $item)
            <tr>
                <td class="text-center">
                    <img src="{{ $item->url_foto }}" class="rounded shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                </td>
                <td class="align-middle fw-bold">{{ $item->nama_sampah }}</td>
                <td class="align-middle">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td class="align-middle">
                    <button class="btn btn-sm btn-warning"
                        onclick="btnEdit('{{ $item->id }}', '{{ $item->nama_sampah }}', '{{ $item->harga }}', '{{ $item->url_foto }}')">
                        Edit
                    </button>

                    <form action="{{ route('sampah.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center py-4 text-muted">Data sampah tidak ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $all_sampah->links() }}
</div>
</div>