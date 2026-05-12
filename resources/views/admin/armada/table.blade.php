{{-- Tabel Section (Bisa Geser) --}}
<div class="table-responsive card shadow-sm">
    <table class="table table-bordered table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th style="width: 80px;">Foto</th>
                <th>Jenis Armada</th>
                <th>Plat Nomor</th>
                <th>Kapasitas (kemasan/karung)</th>
                <th>Tarif Per Km</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($all_armada as $item)
            <tr>
                <td class="text-center">
                    <img src="{{ $item->url_foto }}" class="rounded shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                </td>
                <td class="align-middle fw-bold">{{ $item->jenis_armada }}</td>
                <td class="align-middle">{{ $item->plat_nomor }}</td>
                <td class="align-middle">{{ $item->kapasitas }}</td>
                <td class="align-middle">Rp {{ number_format($item->tarif_per_km, 0, ',', '.') }}</td>
                <td class="align-middle">
                    <button class="btn btn-sm btn-warning"
                        onclick="btnEdit('{{ $item->id }}', '{{ $item->jenis_armada }}', '{{ $item->plat_nomor }}', '{{ $item->kapasitas }}', '{{ $item->tarif_per_km }}', '{{ $item->url_foto }}')">
                        Edit
                    </button>

                    <form action="{{ route('armada.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $all_armada->links() }}
</div>