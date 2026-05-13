@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Daftar Nasabah</h1>

    {{-- Search & Filter Section --}}
    <div class="row mb-3 align-items-end">
        <div class="col-md-8">
            <div class="row g-2">

                <div class="col-md-6">
                    <input type="text"
                        name="search"
                        id="input_search"
                        class="form-control"
                        placeholder="Cari Nama/Email/No Tabungan...">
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
        @include('admin.nasabah.table')
    </div>
</div>

@endsection
@push('script')
<script>
    // 3. UPDATE FUNGSI EDIT (Agar menyesuaikan format rupiah)
    function btnEdit(id, nomor_tabungan) {

        // isi data
        document.getElementById('input_no_buku_tabungan').value = nomor_tabungan;

        // ubah form action
        const form = document.getElementById('formNasabah');
        form.action = `{{ url('/admin/nasabah') }}/${id}`;

        // method PUT
        document.getElementById('methodNasabah').innerHTML = '@method("PUT")';

        // buka modal
        const modal = new bootstrap.Modal(document.getElementById('modalNasabah'));
        modal.show();
    }

    // 3. Fungsi Reset Form ke kondisi "Tambah"
    function resetForm() {
        document.getElementById('formNasabah').reset();
        document.getElementById('methodNasabah').innerHTML = '';
    }

    // AJAX SEARCH + SORT
    function loadData() {

        let search = document.getElementById('input_search').value;
        let sort = document.getElementById('input_sort').value;

        fetch(`/admin/nasabah?search=${search}&sort=${sort}`, {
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