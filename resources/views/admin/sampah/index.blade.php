@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Daftar Sampah</h1>

    {{-- Form Section --}}
    <div class="card mb-5">
        <div class="card-header">
            <h5 id="form-title">Tambah Sampah Baru</h5>
        </div>
        <div class="card-body">
            <!-- URL Action akan berubah otomatis lewat JS -->
            <form id="main-form" action="{{ route('sampah.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <!-- Method ini akan berubah jadi PUT lewat JS saat edit -->
                <div id="method-field"></div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label required">Nama Sampah</label>
                            <input type="text" name="nama_sampah" id="input_nama" class="form-control" autofocus required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Harga (per kg)</label>
                            {{-- Input ini hanya untuk tampilan (ada titiknya) --}}
                            <input type="text" id="harga_display" class="form-control" placeholder="Contoh: 1.500" required>
                            {{-- Input ini yang dikirim ke database (angka bersih) --}}
                            <input type="hidden" name="harga" id="input_harga">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label required">Foto Sampah</label>
                            <input type="file" name="foto_sampah" id="foto_sampah" class="form-control" onchange="previewImage()" accept="image/*">
                        </div>
                        <div class=" mt-2 text-center">
                            <img id="img-preview" src="{{ asset('images/no-image.png') }}" class="img-thumbnail" style="max-height: 150px;">
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" id="btn-submit" class="btn btn-primary mt-3 w-100">Simpan Data</button>
                    <button type="button" id="btn-cancel" class="btn btn-secondary d-none mt-3 w-100" onclick="resetForm()">Batal Edit</button>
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
                        placeholder="Cari nama sampah...">
                </div>

                <div class="col-md-4">
                    <select name="sort"
                        id="sort-input"
                        class="form-select">

                        <option value="">Urutkan Berdasarkan...</option>

                        <option value="harga_asc">
                            Harga Terendah
                        </option>

                        <option value="harga_desc">
                            Harga Tertinggi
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
        @include('admin.sampah.table')
    </div>


    @endsection
    @push('script')
    <script>
        // 1. Fungsi Preview Gambar
        function previewImage() {
            const image = document.querySelector('#foto_sampah');
            const imgPreview = document.querySelector('#img-preview');
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);
            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }

        const hargaDisplay = document.getElementById('harga_display');
        const hargaReal = document.getElementById('input_harga');

        hargaDisplay.addEventListener('keyup', function(e) {
            // Tambahkan format titik saat mengetik
            hargaDisplay.value = formatRupiah(this.value);
            // Simpan angka bersih (tanpa titik) ke input hidden untuk dikirim ke DB
            hargaReal.value = this.value.replace(/\./g, '');
        });

        function formatRupiah(angka) {
            let number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            return split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        }

        // 3. UPDATE FUNGSI EDIT (Agar menyesuaikan format rupiah)
        function btnEdit(id, nama, harga, foto) {
            document.getElementById('form-title').innerText = 'Edit Data Sampah';
            document.getElementById('input_nama').focus();
            document.getElementById('input_nama').value = nama;

            // Isi harga ke input display (dengan format) dan input hidden (angka bersih)
            document.getElementById('harga_display').value = formatRupiah(harga.toString());
            document.getElementById('input_harga').value = harga;

            document.getElementById('img-preview').src = foto;

            const form = document.getElementById('main-form');
            form.action = '/admin/sampah/' + id;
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
            document.getElementById('form-title').innerText = 'Tambah Sampah Baru';
            document.getElementById('main-form').reset();
            document.getElementById('main-form').action = "{{ route('sampah.store') }}";
            document.getElementById('method-field').innerHTML = '';
            document.getElementById('img-preview').src = "{{ asset('images/no-image.png') }}";
            document.getElementById('btn-submit').innerText = 'Simpan Data';
            document.getElementById('btn-submit').classList.replace('btn-success', 'btn-primary');
            document.getElementById('btn-cancel').classList.add('d-none');
            document.getElementById('input_nama').focus();
        }

        // AJAX SEARCH + SORT
        function loadData() {

            let search = document.getElementById('search-input').value;
            let sort = document.getElementById('sort-input').value;

            fetch(`/admin/sampah?search=${search}&sort=${sort}`, {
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

        // sort tanpa refresh
        document.getElementById('sort-input')
            .addEventListener('change', function() {

                loadData();

            });
    </script>
    @endpush