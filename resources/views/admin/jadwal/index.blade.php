@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Daftar Jadwal</h1>

    {{-- Form Section --}}
    <div class="card mb-5">
        <div class="card-header">
            <h5 id="form-title">Tambah Jadwal Baru</h5>
        </div>
        <div class="card-body">
            <!-- URL Action akan berubah otomatis lewat JS -->
            <form id="main-form" action="{{ route('jadwal.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <!-- Method ini akan berubah jadi PUT lewat JS saat edit -->
                <div id="method-field"></div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label required d-block">
                                Status Libur
                            </label>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                    type="radio"
                                    name="status_libur"
                                    id="status_buka"
                                    value="0"
                                    checked>

                                <label class="form-check-label" for="status_buka">
                                    Buka
                                </label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                    type="radio"
                                    name="status_libur"
                                    id="status_libur"
                                    value="1">

                                <label class="form-check-label" for="status_libur">
                                    Libur
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Hari</label>
                            <input type="text" name="hari" id="input_hari" class="form-control" autofocus required>
                        </div>

                    </div>

                    <div class="mt-3">
                        <button type="submit" id="btn-submit" class="btn btn-primary mt-3 w-100">Simpan Data</button>
                        <button type="button" id="btn-cancel" class="btn btn-secondary d-none mt-3 w-100" onclick="resetForm()">Batal Edit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div id="table-data">
        @include('admin.jadwal.table')
    </div>

    <!-- MODAL TAMBAH SESI -->
    <div class="modal fade"
        id="modalTambahSesi"
        tabindex="-1"
        aria-hidden="true">

        <div class="modal-dialog">

            <div class="modal-content">

                <form id="formTambahSesi"
                    action="{{ route('sesi.store') }}"
                    method="POST">

                    @csrf
                    <div id="methodSesi"></div>
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">
                            Tambah Sesi
                        </h5>
                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                        </button>
                    </div>

                    <div class="modal-body">
                        {{-- ID JADWAL --}}
                        <input type="hidden"
                            name="id_jadwal"
                            id="input_jadwal_id">
                        {{-- JAM BUKA --}}
                        <div class="mb-3">
                            <label class="form-label required">
                                Jam Buka
                            </label>
                            <input type="time"
                                name="jam_buka"
                                id="input_jam_buka"
                                class="form-control"
                                required>
                        </div>

                        {{-- JAM TUTUP --}}
                        <div class="mb-3">
                            <label class="form-label required">
                                Jam Tutup
                            </label>
                            <input type="time"
                                name="jam_tutup"
                                id="input_jam_tutup"
                                class="form-control"
                                required>
                        </div>

                        {{-- KUOTA --}}
                        <div class="mb-3">
                            <label class="form-label required">
                                Kuota Slot
                            </label>
                            <input type="number"
                                name="kouta_slot"
                                id="input_kouta"
                                class="form-control"
                                required>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                            Batal
                        </button>
                        <button type="submit"
                            class="btn btn-primary">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@endsection
@push('script')
<script>
    function setJadwal(id) {
        document.getElementById('input_jadwal_id').value = id;
    }

    // 3. UPDATE FUNGSI EDIT (Agar menyesuaikan format rupiah)
    function btnEdit(id, hari, status_libur) {
        document.getElementById('form-title').innerText = 'Edit Data Jadwal';
        document.getElementById('input_hari').focus();
        document.getElementById('input_hari').value = hari;
        document.getElementById(
            status_libur == 1 ?
            'status_libur' :
            'status_buka'
        ).checked = true;

        const form = document.getElementById('main-form');
        form.action = '/admin/jadwal/' + id;
        document.getElementById('method-field').innerHTML = '@method("PUT")';
        document.getElementById('btn-submit').innerText = 'Update Data';
        document.getElementById('btn-cancel').classList.remove('d-none');
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    // 3. Fungsi Reset Form ke kondisi "Tambah"
    function resetForm() {
        document.getElementById('form-title').innerText = 'Tambah Jadwal Baru';
        document.getElementById('main-form').reset();
        document.getElementById('main-form').action = "{{ route('jadwal.store') }}";
        document.getElementById('method-field').innerHTML = '';
        document.getElementById('btn-submit').innerText = 'Simpan Data';
        document.getElementById('btn-submit').classList.replace('btn-success', 'btn-primary');
        document.getElementById('btn-cancel').classList.add('d-none');
        document.getElementById('input_hari').focus();
    }


    function editSesi(id, id_jadwal, jam_buka, jam_tutup, kouta_slot) {

        // buka modal
        const modal = new bootstrap.Modal(document.getElementById('modalTambahSesi'));
        modal.show();

        // ubah title
        document.getElementById('modalTitle').innerText = 'Edit Sesi';

        // isi form
        document.getElementById('input_jadwal_id').value = id_jadwal;
        document.getElementById('input_jam_buka').value = jam_buka;
        document.getElementById('input_jam_tutup').value = jam_tutup;
        document.getElementById('input_kouta').value = kouta_slot;

        // ubah action form
        const form = document.getElementById('formTambahSesi');
        form.action = '/admin/sesi/' + id;

        // tambahkan method PUT
        document.getElementById('methodSesi').innerHTML =
            '@method("PUT")';
    }
</script>
@endpush