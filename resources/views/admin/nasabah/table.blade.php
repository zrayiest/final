<div class="table-responsive card shadow-sm">
    <table class="table table-bordered table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No. Telp</th>
                <th>Kategori Nasabah</th>
                <th>Nomor Buku Tabungan</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($nasabah as $item)
            <tr>
                <td class="align-middle">
                    {{ $nasabah->firstItem() + $loop->index }}
                </td>

                <td class="align-middle fw-bold">{{ $item->name }}</td>
                <td class="align-middle">{{ $item->email }}</td>
                <td class="align-middle">{{ $item->no_telp }}</td>
                <td class="align-middle">
                    {{ $item->kategori_nasabah == 1 ? "Individual" : "Institusi" }}
                </td>
                <td class="align-middle">
                    {{ $item->no_buku_tabungan ?: 'N/A' }}
                </td>

                <td class="align-middle">
                    <button class="btn btn-sm btn-warning"
                        onclick="btnEdit('{{ $item->id }}', '{{ $item->no_buku_tabungan }}')">
                        Edit
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-4 text-muted">
                    Data tidak ditemukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>
<div class="mt-3">
    {{ $nasabah->links() }}
</div>
<!-- MODAL EDIT NASABAH -->
<div class="modal fade" id="modalNasabah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="formNasabah" method="POST">
                @csrf
                <div id="methodNasabah"></div>

                <div class="modal-header">
                    <h5 class="modal-title">Edit Nasabah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label required">Nomor Buku Tabungan</label>
                        <input type="text"
                            name="no_buku_tabungan"
                            id="input_no_buku_tabungan"
                            class="form-control"
                            required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>