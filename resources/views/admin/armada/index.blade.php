@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Daftar Armada</h1>

    {{-- Form Section --}}
    <div class="card mb-5">
        <div class="card-header">
            <h5 id="form-title">Tambah Armada Baru</h5>
        </div>
        <div class="card-body">
            <!-- URL Action akan berubah otomatis lewat JS -->
            <form id="main-form" action="{{ route('armada.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <!-- Method ini akan berubah jadi PUT lewat JS saat edit -->
                <div id="method-field"></div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label required">
                                Jenis Armada
                            </label>

                            <select name="jenis_armada"
                                id="input_jenis_armada"
                                class="form-select"
                                autofocus
                                required>

                                <option value="">-- Pilih Jenis Armada --</option>

                                <option value="Motor">
                                    Motor
                                </option>

                                <option value="Roda Tiga">
                                    Roda Tiga
                                </option>

                                <option value="Pick Up">
                                    Pick Up
                                </option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Plat Nomor</label>
                            <input type="text" name="plat_nomor" id="input_plat" class="form-control" placeholder="Contoh: L 3277 JF" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Kapasitas (kemasan/karung)</label>
                            <input type="number" name="kapasitas" id="input_kapasitas" class="form-control" placeholder="Contoh: 5" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Tarif Per Km</label>
                            {{-- Input ini hanya untuk tampilan (ada titiknya) --}}
                            <input type="text" id="harga_display" class="form-control" placeholder="Contoh: 1.500" required>
                            {{-- Input ini yang dikirim ke database (angka bersih) --}}
                            <input type="hidden" name="tarif_per_km" id="input_tarif">
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Foto Armada</label>
                            <input type="file" name="foto_armada" id="foto_armada" class="form-control" onchange="previewImage()" accept="image/*">
                        </div>
                        <div class=" mt-2 text-center">
                            <img id="img-preview" src="{{ asset('images/no-image.png') }}" class="img-thumbnail" style="max-height: 150px;">
                        </div>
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
                    id="input_search"
                    class="form-control"
                    placeholder="Cari jenis armada / plat nomor...">
            </div>

            <div class="col-md-4">
                <select name="sort"
                    id="input_sort"
                    class="form-select">

                    <option value="">Urutkan Berdasarkan...</option>

                    <option value="tarif_asc">
                        Tarif Terendah
                    </option>

                    <option value="tarif_desc">
                        Tarif Tertinggi
                    </option>

                    <option value="jenis_armada_asc">
                        Jenis Armada (A-Z)
                    </option>

                    <option value="jenis_armada_desc">
                        Jenis Armada (Z-A)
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
    @include('admin.armada.table')
</div>


@endsection
@push('script')
<script>
    // 1. Fungsi Preview Gambar
    function previewImage() {
        const image = document.querySelector('#foto_armada');
        const imgPreview = document.querySelector('#img-preview');
        const oFReader = new FileReader();
        oFReader.readAsDataURL(image.files[0]);
        oFReader.onload = function(oFREvent) {
            imgPreview.src = oFREvent.target.result;
        }
    }

    const tarifDisplay = document.getElementById('harga_display');
    const tarifReal = document.getElementById('input_tarif');

    tarifDisplay.addEventListener('keyup', function(e) {
        // Tambahkan format titik saat mengetik
        tarifDisplay.value = formatRupiah(this.value);
        // Simpan angka bersih (tanpa titik) ke input hidden untuk dikirim ke DB
        tarifReal.value = this.value.replace(/\./g, '');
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

    document.getElementById('input_plat')
        .addEventListener('input', function() {

            this.value = this.value.toUpperCase();

        });

    // 3. UPDATE FUNGSI EDIT (Agar menyesuaikan format rupiah)
    function btnEdit(id, jenis_armada, plat_nomor, kapasitas, tarif, foto) {
        document.getElementById('form-title').innerText = 'Edit Data Armada';
        document.getElementById('input_jenis_armada').focus();
        document.getElementById('input_jenis_armada').value = jenis_armada;
        document.getElementById('input_plat').value = plat_nomor;
        document.getElementById('input_kapasitas').value = kapasitas;

        // Isi tarif ke input display (dengan format) dan input hidden (angka bersih)
        document.getElementById('harga_display').value = formatRupiah(tarif.toString());
        document.getElementById('input_tarif').value = tarif;

        document.getElementById('img-preview').src = foto;

        const form = document.getElementById('main-form');
        form.action = `{{ url('admin/armada') }}/${id}`;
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
        document.getElementById('form-title').innerText = 'Tambah Armada Baru';
        document.getElementById('main-form').reset();
        document.getElementById('main-form').action = "{{ route('armada.store') }}";
        document.getElementById('method-field').innerHTML = '';
        document.getElementById('img-preview').src = "{{ asset('images/no-image.png') }}";
        document.getElementById('btn-submit').innerText = 'Simpan Data';
        document.getElementById('btn-submit').classList.replace('btn-success', 'btn-primary');
        document.getElementById('btn-cancel').classList.add('d-none');
        document.getElementById('input_jenis_armada').focus();
    }

    // AJAX SEARCH + SORT
    function loadData() {

        let search = document.getElementById('input_search').value;
        let sort = document.getElementById('input_sort').value;

        fetch(`/admin/armada?search=${search}&sort=${sort}`, {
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