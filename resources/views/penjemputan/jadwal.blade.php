@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                {{-- HEADER --}}
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Penjemputan Sampah</h5>
                            <small>Tahap 1 dari 5 • Alamat & Jadwal</small>
                        </div>

                        <span class="badge bg-light text-primary">
                            Step 1
                        </span>
                    </div>
                </div>

                <div class="card-body p-4">

                    {{-- =========================
                        ALAMAT
                    ========================== --}}
                    <div class="mb-5">

                        <div class="mb-3">
                            <h6 class="fw-bold mb-1">
                                Alamat Penjemputan <span style="color: red;"> *</span>
                            </h6>

                            <small class="text-muted">
                                Pilih alamat yang akan digunakan untuk penjemputan
                            </small>
                        </div>

                        <div class="row g-3">

                            @foreach($alamats as $index => $alamat)

                            <div class="col-md-6 alamat-item {{ $index >= 4 ? 'd-none extra-alamat' : '' }}">

                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="id_alamat"
                                    form="step1-form"
                                    id="alamat{{ $alamat->id }}"
                                    value="{{ $alamat->id }}"
                                    autocomplete="off"
                                    required
                                    {{ old('id_alamat') == $alamat->id ? 'checked' : '' }}>

                                <label
                                    class="card h-100 border alamat-option"
                                    for="alamat{{ $alamat->id }}"
                                    style="cursor:pointer;">

                                    <div class="card-body">

                                        <div class="d-flex justify-content-between">

                                            <div>

                                                <h6 class="mb-1">
                                                    {{ $alamat->inisial ?: 'Alamat' }}
                                                </h6>

                                                <div class="small text-muted mb-2">
                                                    {{ $alamat->detail_jalan ?: 'Alamat tidak tersedia' }}
                                                </div>

                                                <small class="text-secondary">
                                                    {{ $alamat->patokan ?: '-' }}
                                                </small>

                                            </div>

                                            <div>
                                                <span class="badge bg-light text-dark">
                                                    Pilih
                                                </span>
                                            </div>

                                        </div>

                                    </div>

                                </label>

                            </div>



                            @endforeach

                        </div>
                        @if(count($alamats) > 4)
                        <div class="text-center mt-3">
                            <button type="button" id="toggleAlamat" class="btn btn-outline-primary btn-sm">
                                Lihat Semua
                            </button>
                        </div>
                        @endif

                    </div>

                    {{-- =========================
                        TUJUAN
                    ========================== --}}
                    <div class="mb-5">

                        <div class="card bg-light border-0">

                            <div class="card-body">

                                <small class="text-muted d-block mb-1">
                                    Tujuan Penjemputan
                                </small>

                                <h6 class="mb-1">
                                    {{ $profil->nama_instansi }}
                                </h6>

                                <small class="text-secondary">
                                    {{ $profil->alamat }}
                                </small>

                            </div>

                        </div>

                    </div>

                    {{-- =========================
                        KETERANGAN
                    ========================== --}}
                    <div class="mb-5">

                        <label class="form-label fw-semibold required">
                            Keterangan Lokasi Sampah
                        </label>

                        <div class="mb-3">

                            <div class="d-flex justify-content-center">
                                <div class="btn-group" role="group" aria-label="Posisi Sampah">

                                    <input type="radio" class="btn-check" name="posisi_sampah" id="open"
                                        value="open" form="step1-form"
                                        {{ old('posisi_sampah') == 'open' ? 'checked' : '' }}
                                        required>

                                    <label class="btn btn-outline-primary" for="open">
                                        Di Luar Rumah Sampah / Tempat Sampah
                                    </label>

                                    <input type="radio" class="btn-check" name="posisi_sampah" id="bin"
                                        value="bin" form="step1-form"
                                        {{ old('posisi_sampah') == 'bin' ? 'checked' : '' }}>

                                    <label class="btn btn-outline-primary" for="bin">
                                        Dalam Rumah Sampah / Tempat Sampah
                                    </label>

                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- =========================
                        JADWAL
                    ========================== --}}
                    <div>

                        <div class="mb-3">
                            <h6 class="fw-bold mb-1">Jadwal Penjemputan <span style="color: red;"> *</span></h6>
                            <small class="text-muted">Pilih tanggal dan jam yang tersedia</small>
                        </div>

                        <div class="accordion" id="accordionJadwal">

                            @foreach($jadwals as $index => $item)

                            @php
                            $collapseId = "collapseJadwal".$index;
                            $headingId = "headingJadwal".$index;
                            @endphp

                            <div class="accordion-item mb-2 border rounded-3">

                                {{-- HEADER --}}
                                <h2 class="accordion-header" id="{{ $headingId }}">

                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#{{ $collapseId }}"
                                        aria-expanded="false"
                                        aria-controls="{{ $collapseId }}">

                                        <div class="d-flex justify-content-between w-100 align-items-center me-2">

                                            <div>
                                                <div class="fw-semibold">
                                                    {{ \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('l') }}
                                                </div>

                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($item['tanggal'])->format('d M Y') }}
                                                </small>
                                            </div>

                                            @if($item['disabled'])

                                            <span class="badge bg-danger-subtle text-danger border ms-3">
                                                Tutup
                                            </span>

                                            @else

                                            <span class="badge bg-success-subtle text-success border ms-3">
                                                Buka
                                            </span>

                                            @endif

                                        </div>

                                    </button>

                                </h2>

                                {{-- BODY --}}
                                <div id="{{ $collapseId }}"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="{{ $headingId }}"
                                    data-bs-parent="#accordionJadwal">

                                    <div class="accordion-body">

                                        @if(!$item['disabled'])

                                        <div class="d-flex flex-wrap gap-2">

                                            @foreach($item['sesis'] as $sesi)

                                            <input
                                                type="radio"
                                                class="btn-check"
                                                name="id_sesi"
                                                form="step1-form"
                                                id="id_sesi{{ $item['tanggal'] }}{{ $sesi['id_sesi'] }}"
                                                value="{{ $sesi['id_sesi'] }}"
                                                data-tanggal="{{ $item['tanggal'] }}"
                                                autocomplete="off"
                                                required
                                                {{ $sesi['slot_tersisa'] <= 0 ? 'disabled' : '' }}>

                                            <label
                                                class="btn btn-outline-secondary rounded-pill"
                                                for="id_sesi{{ $item['tanggal'] }}{{ $sesi['id_sesi'] }}">

                                                {{ \Carbon\Carbon::createFromFormat('H:i:s', $sesi['jam_buka'])->format('H:i') }}
                                                -
                                                {{ \Carbon\Carbon::createFromFormat('H:i:s', $sesi['jam_tutup'])->format('H:i') }}

                                                <span class="ms-1">
                                                    • {{ $sesi['slot_tersisa'] }} slot
                                                </span>

                                            </label>

                                            @endforeach

                                        </div>

                                        @else

                                        <div class="small text-muted">
                                            Tidak ada jadwal tersedia pada hari ini
                                        </div>

                                        @endif

                                    </div>

                                </div>

                            </div>

                            @endforeach

                        </div>

                    </div>

                </div>

                {{-- FOOTER --}}
                <div class="card-footer bg-white border-top py-3">

                    <div class="d-flex gap-3 justify-content-center">

                        <a href="{{ route('dashboard') }}"
                            class="btn btn-light border">

                            Kembali ke Dashboard

                        </a>

                        <button
                            type="submit"
                            form="step1-form"
                            id="submitBtn"
                            class="btn btn-primary px-4">

                            <span id="btnText">Pilih Kategori Sampah</span>

                            <span id="btnLoading" class="d-none ms-2">
                                <span class="spinner-border spinner-border-sm" role="status"></span>
                            </span>

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<form
    id="step1-form"
    method="POST"
    action="{{ route('penjemputan.store.jadwal') }}">
    <input type="hidden" name="tanggal" id="tanggalDipilih">

    @csrf

</form>

<style>
    .btn-check:checked+.alamat-option {
        border-color: #0d6efd !important;
        box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, .15);
    }

    .btn-check:checked+.btn-outline-secondary {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: white;
    }
</style>
@endsection

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('input[name="id_sesi"]').forEach(radio => {

            radio.addEventListener('change', function() {

                document.getElementById('tanggalDipilih').value =
                    this.dataset.tanggal;
            });

        });

        const btn = document.getElementById('toggleAlamat');
        if (!btn) return;

        let expanded = false;

        btn.addEventListener('click', function() {

            const items = document.querySelectorAll('.extra-alamat');

            expanded = !expanded;

            items.forEach(el => {
                el.classList.toggle('d-none', !expanded);
            });

            btn.innerText = expanded ? 'Sembunyikan' : 'Lihat Semua';
        });

        const form = document.getElementById('step1-form');
        const btnS = document.getElementById('submitBtn');
        const text = document.getElementById('btnText');
        const loading = document.getElementById('btnLoading');

        if (!form || !btnS) return;

        form.addEventListener('submit', function() {

            // disable button
            btnS.disabled = true;

            // ubah text
            text.innerText = 'Memproses';

            // tampilkan spinner
            loading.classList.remove('d-none');

        });
    });
</script>
@endpush