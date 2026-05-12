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
</div>


@endsection
@push('script')
<script>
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
</script>
@endpush