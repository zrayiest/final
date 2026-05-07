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
                            <input type="text" name="nama_sampah" id="input_nama" class="form-control" required>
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
                            <input type="file" name="foto_sampah" id="foto_sampah" class="form-control" onchange="previewImage()" accept="image/*" required>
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
            <form action="{{ route('sampah.index') }}" method="GET" class="row g-2">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari nama sampah..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        <option value="">Urutkan Berdasarkan...</option>
                        <option value="harga_asc" {{ request('sort') == 'harga_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="harga_desc" {{ request('sort') == 'harga_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Data Terbaru</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100" type="submit">Cari</button>
                </div>
            </form>
        </div>
        <div class="col-md-4 text-end">
            @if(request('search') || request('sort'))
            <a href="{{ route('sampah.index') }}" class="btn btn-outline-danger">Reset Filter</a>
            @endif
        </div>
    </div>

    {{-- Tabel Section (Bisa Geser) --}}
    <div class="table-responsive card shadow-sm">
        <table class="table table-bordered table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width: 80px;">Foto</th>
                    <th>Nama Sampah</th>
                    <th>Harga</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($all_sampah as $item)
                <tr>
                    <td class="text-center">
                        <img src="{{ $item->url_foto }}" class="rounded shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                    </td>
                    <td class="align-middle fw-bold">{{ $item->nama_sampah }}</td>
                    <td class="align-middle">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td class="align-middle">
                        <button class="btn btn-sm btn-warning"
                            onclick="btnEdit('{{ $item->id }}', '{{ $item->nama_sampah }}', '{{ $item->harga }}', '{{ $item->url_foto }}')">
                            Edit
                        </button>

                        <form action="{{ route('sampah.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">Data sampah tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $all_sampah->links() }}
    </div>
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
    }
</script>
@endpush