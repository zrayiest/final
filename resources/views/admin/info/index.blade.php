@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Daftar Informasi</h1>

    {{-- Form Section --}}
    <div class="card mb-5">
        <div class="card-header">
            <h5 id="form-title">Tambah Informasi Baru</h5>
        </div>
        <div class="card-body">
            <!-- URL Action akan berubah otomatis lewat JS -->
            <form id="main-form" action="{{ route('info.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <!-- Method ini akan berubah jadi PUT lewat JS saat edit -->
                <div id="method-field"></div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label required d-block">
                                Status Aktif
                            </label>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                    type="radio"
                                    name="status_aktif"
                                    id="status_tampil"
                                    value="1"
                                    checked>

                                <label class="form-check-label" for="status_tampil">
                                    Tampil
                                </label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                    type="radio"
                                    name="status_aktif"
                                    id="status_sembunyi"
                                    value="0">

                                <label class="form-check-label" for="status_sembunyi">
                                    Sembunyi
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Isi Informasi</label>
                            <input type="text" name="isi" id="input_isi" class="form-control" autofocus required>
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

    {{-- Search & Filter Section --}}
    <div class="row mb-3 align-items-end">
        <div class="col-md-8">
            <div class="row g-2">

                <div class="col-md-6">
                    <input type="text"
                        name="search"
                        id="search-input"
                        class="form-control"
                        placeholder="Cari informasi...">
                </div>
            </div>
        </div>
    </div>

    <div id="table-data">
        @include('admin.info.table')
    </div>


    @endsection
    @push('script')
    <script>
        // 3. UPDATE FUNGSI EDIT (Agar menyesuaikan format rupiah)
        function btnEdit(id, isi, status_aktif) {
            document.getElementById('form-title').innerText = 'Edit Data Informasi';
            document.getElementById('input_isi').focus();
            document.getElementById('input_isi').value = isi;
            if (status_aktif === 1) {
                document.getElementById('status_tampil').checked = true;
            } else {
                document.getElementById('status_sembunyi').checked = true;
            }

            const form = document.getElementById('main-form');
            form.action = '/admin/info/' + id;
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
            document.getElementById('form-title').innerText = 'Tambah Informasi Baru';
            document.getElementById('main-form').reset();
            document.getElementById('main-form').action = "{{ route('info.store') }}";
            document.getElementById('method-field').innerHTML = '';
            document.getElementById('btn-submit').innerText = 'Simpan Data';
            document.getElementById('btn-submit').classList.replace('btn-success', 'btn-primary');
            document.getElementById('btn-cancel').classList.add('d-none');
            document.getElementById('input_isi').focus();
        }

        // AJAX SEARCH + SORT
        function loadData() {

            let search = document.getElementById('search-input').value;

            fetch(`/admin/info?search=${search}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(data => {
                    document.getElementById('table-data').innerHTML = data;
                });
        }

        // realtime search
        document.getElementById('search-input')
            .addEventListener('keyup', function() {

                loadData();

            });
    </script>
    @endpush
</div>