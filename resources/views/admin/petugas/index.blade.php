@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Daftar Petugas</h1>

    {{-- Form Section --}}
    <div class="card mb-5">
        <div class="card-header">
            <h5 id="form-title">Tambah Petugas Baru</h5>
        </div>
        <div class="card-body">
            <!-- URL Action akan berubah otomatis lewat JS -->
            <form id="main-form" action="{{ route('petugas.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <!-- Method ini akan berubah jadi PUT lewat JS saat edit -->
                <div id="method-field"></div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label required">Nama Petugas</label>
                            <input type="text" name="name" id="input_name" class="form-control" autofocus required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Email</label>
                            <input type="email" name="email" id="input_email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Nomor Telepon</label>
                            <input type="text" name="no_telp" id="input_no_telp" class="form-control" required>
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
                        id="input_search"
                        class="form-control"
                        placeholder="Cari nama petugas...">
                </div>

                <div class="col-md-4">
                    <select name="sort"
                        id="input_sort"
                        class="form-select">

                        <option value="">Urutkan Berdasarkan...</option>

                        <option value="name_asc">
                            Nama A-Z
                        </option>
                        <option value="name_desc">
                            Nama Z-A
                        </option>
                        <option value="terbaru">
                            Data Terbaru
                        </option>

                    </select>
                </div>

            </div>
        </div>
    </div>

    <div id="table-data">
        @include('admin.petugas.table')
    </div>
</div>

@endsection
@push('script')
<script>
    // 3. UPDATE FUNGSI EDIT (Agar menyesuaikan format rupiah)
    function btnEdit(id, name, email, no_telp) {
        document.getElementById('form-title').innerText = 'Edit Data Petugas';
        document.getElementById('input_name').focus();
        document.getElementById('input_name').value = name;
        document.getElementById('input_email').value = email;
        document.getElementById('input_no_telp').value = no_telp;

        const form = document.getElementById('main-form');
        form.action = '/admin/petugas/' + id;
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
        document.getElementById('form-title').innerText = 'Tambah Petugas Baru';
        document.getElementById('main-form').reset();
        document.getElementById('main-form').action = "{{ route('petugas.store') }}";
        document.getElementById('method-field').innerHTML = '';
        document.getElementById('btn-submit').innerText = 'Simpan Data';
        document.getElementById('btn-submit').classList.replace('btn-success', 'btn-primary');
        document.getElementById('btn-cancel').classList.add('d-none');
        document.getElementById('input_name').focus();
    }

    // AJAX SEARCH + SORT
    function loadData() {

        let search = document.getElementById('input_search').value;
        let sort = document.getElementById('input_sort').value;

        fetch(`/admin/petugas?search=${search}&sort=${sort}`, {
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
    document.getElementById('input_search')
        .addEventListener('keyup', function() {

            loadData();

        });

    // sort tanpa refresh
    document.getElementById('input_sort')
        .addEventListener('change', function() {

            loadData();

        });
</script>
@endpush