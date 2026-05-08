@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Daftar Frequently Aksed Questions</h1>

    {{-- Form Section --}}
    <div class="card mb-5">
        <div class="card-header">
            <h5 id="form-title">Tambah FAQ Baru</h5>
        </div>
        <div class="card-body">
            <!-- URL Action akan berubah otomatis lewat JS -->
            <form id="main-form" action="{{ route('faq.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <!-- Method ini akan berubah jadi PUT lewat JS saat edit -->
                <div id="method-field"></div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label required">Pertanyaan</label>
                            <input type="text" name="pertanyaan" id="input_pertanyaan" class="form-control" autofocus required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Jawaban</label>
                            <input type="text" name="jawaban" id="input_jawaban" class="form-control" required>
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
                        placeholder="Cari pertanyaan...">
                </div>
            </div>
        </div>
    </div>

    <div id="table-data">
        @include('admin.faq.table')
    </div>


    @endsection
    @push('script')
    <script>
        // 3. UPDATE FUNGSI EDIT (Agar menyesuaikan format rupiah)
        function btnEdit(id, pertanyaan, jawaban) {
            document.getElementById('form-title').innerText = 'Edit Data FAQ';
            document.getElementById('input_pertanyaan').focus();
            document.getElementById('input_pertanyaan').value = pertanyaan;
            document.getElementById('input_jawaban').value = jawaban;

            const form = document.getElementById('main-form');
            form.action = '/admin/faq/' + id;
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
            document.getElementById('form-title').innerText = 'Tambah faq Baru';
            document.getElementById('main-form').reset();
            document.getElementById('main-form').action = "{{ route('faq.store') }}";
            document.getElementById('method-field').innerHTML = '';
            document.getElementById('btn-submit').innerText = 'Simpan Data';
            document.getElementById('btn-submit').classList.replace('btn-success', 'btn-primary');
            document.getElementById('btn-cancel').classList.add('d-none');
            document.getElementById('input_pertanyaan').focus();
        }

        // AJAX SEARCH + SORT
        function loadData() {

            let search = document.getElementById('search-input').value;

            fetch(`/admin/faq?search=${search}`, {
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