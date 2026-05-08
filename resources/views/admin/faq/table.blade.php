{{-- Tabel Section (Bisa Geser) --}}
<div class="table-responsive card shadow-sm">
    <table class="table table-bordered table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>Pertanyaan</th>
                <th>Jawaban</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($all_faq as $item)
            <tr>
                <td class="align-middle">{{ $item->pertanyaan }}</td>
                <td class="align-middle">{{ $item->jawaban }}</td>
                <td class="align-middle">
                    <button class="btn btn-sm btn-warning"
                        onclick="btnEdit('{{ $item->id }}', '{{ $item->pertanyaan }}', '{{ $item->jawaban }}')">
                        Edit
                    </button>

                    <form action="{{ route('faq.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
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
    {{ $all_faq->links() }}
</div>