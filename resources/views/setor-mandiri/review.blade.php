@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="card border-0 shadow-lg overflow-hidden">

                {{-- HEADER --}}
                <div class="bg-warning text-dark py-4 px-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h4 class="fw-bold mb-1">
                                Setor Mandiri
                            </h4>

                            <small>
                                Tahap 4 dari 4 • Review & Konfirmasi
                            </small>

                        </div>

                        <span class="badge bg-dark text-warning px-3 py-2">
                            Step 4
                        </span>

                    </div>

                </div>

                {{-- FORM --}}
                <form action="{{ route('setor.mandiri.book.store')  }}" method="POST">
                    @csrf

                    {{-- INFORMASI --}}
                    <div class="p-4 border-bottom">

                        <div class="row g-4">

                            {{-- LOKASI --}}
                            <div class="col-12 col-md-6">

                                <div class="card border-0 shadow-sm rounded-4 h-100">

                                    <div class="card-body text-center p-4">

                                        <h6 class="text-muted mb-3">
                                            Lokasi Setor Mandiri
                                        </h6>

                                        <h5 class="fw-bold mb-2">
                                            {{ $profil->nama_instansi }}
                                        </h5>

                                        <p class="text-muted small mb-2">
                                            {{ $profil->alamat }}
                                        </p>

                                        <span class="badge bg-warning text-dark px-3 py-2">
                                            {{ $profil->kontak_cs }}
                                        </span>

                                    </div>

                                </div>

                            </div>

                            {{-- JADWAL --}}
                            <div class="col-12 col-md-6">

                                <div class="card border-0 shadow-sm rounded-4 h-100">

                                    <div class="card-body text-center p-4">

                                        <h6 class="text-muted mb-3">
                                            Jadwal Setor
                                        </h6>

                                        <h5 class="fw-bold mb-2">

                                            {{ \Carbon\Carbon::parse($session['jadwal']['tanggal'])->translatedFormat('d F Y') }}

                                        </h5>

                                        <div>

                                            <span class="badge bg-warning text-dark px-4 py-2 shadow-sm">

                                                {{ \Carbon\Carbon::parse($sesi->jam_buka)->format('H:i') }}
                                                -
                                                {{ \Carbon\Carbon::parse($sesi->jam_tutup)->format('H:i') }}

                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- JENIS SAMPAH --}}
                    <div class="p-4 border-bottom">

                        <h5 class="fw-bold mb-4">
                            Jenis Sampah
                        </h5>

                        <div class="d-flex flex-wrap gap-3">

                            @forelse($sampahs as $sampah)

                            <div class="card border-0 shadow-sm rounded-pill">

                                <div class="card-body py-2 px-4">

                                    <div class="fw-semibold">

                                        {{ $sampah->nama_sampah }}

                                    </div>

                                    <small class="text-success">

                                        Rp {{ number_format($sampah->harga) }}

                                    </small>

                                </div>

                            </div>

                            @empty

                            <span class="text-muted">
                                Tidak ada jenis sampah
                            </span>

                            @endforelse

                        </div>

                    </div>

                    {{-- FOTO --}}
                    <div class="p-4 border-bottom">

                        <h5 class="fw-bold mb-4">
                            Foto Sampah
                        </h5>

                        @php
                        $fotos = $session['foto']['foto_sampah'] ?? [];
                        $fotos = is_array($fotos) ? $fotos : [$fotos];
                        @endphp

                        @if(count($fotos))

                        <div class="row g-3">

                            @foreach($fotos as $foto)

                            <div class="col-6 col-md-4 col-lg-3">

                                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                                    <img
                                        src="{{ asset('storage/' . $foto) }}"
                                        alt="Foto Sampah"
                                        class="img-fluid"
                                        style="height: 180px; object-fit: cover;">

                                </div>

                            </div>

                            @endforeach

                        </div>

                        @else

                        <span class="text-muted">
                            Tidak ada foto
                        </span>

                        @endif

                    </div>

                    {{-- METODE --}}
                    <div class="p-4 border-bottom">

                        <h5 class="fw-bold mb-4">
                            Metode Pencairan <span style="color: red;"> *</span>
                        </h5>

                        <div class="row g-3">

                            {{-- TABUNGAN --}}
                            @if(auth()->user()->no_buku_tabungan)

                            <div class="col-md-6">

                                <input
                                    class="btn-check"
                                    type="radio"
                                    name="metode_pencairan"
                                    id="tabungan"
                                    value="tabungan"
                                    required>

                                <label class="card border-0 shadow-sm rounded-4 h-100 metode-card"
                                    for="tabungan"
                                    style="cursor:pointer;">

                                    <div class="card-body p-4">

                                        <div>

                                            <h6 class="fw-bold mb-1">
                                                Tabungan BSIS
                                            </h6>

                                            <small class="text-muted">
                                                {{ auth()->user()->no_buku_tabungan }}
                                            </small>

                                        </div>

                                    </div>

                                </label>

                            </div>

                            @endif

                            {{-- TRANSFER --}}
                            @if(auth()->user()->no_rekening)

                            <div class="col-md-6">

                                <input
                                    class="btn-check"
                                    type="radio"
                                    name="metode_pencairan"
                                    id="transfer"
                                    value="transfer"
                                    required>

                                <label class="card border-0 shadow-sm rounded-4 h-100 metode-card"
                                    for="transfer"
                                    style="cursor:pointer;">

                                    <div class="card-body p-4">

                                        <div>

                                            <h6 class="fw-bold mb-1">
                                                Transfer {{ auth()->user()->nama_bank }}
                                            </h6>

                                            <small class="text-muted">
                                                {{ auth()->user()->no_rekening }}
                                            </small>

                                        </div>

                                    </div>

                                </label>

                            </div>

                            @endif

                        </div>

                    </div>

                    {{-- BUTTON --}}
                    <div class="p-4">

                        <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">

                            <a href="{{ route('setor.mandiri.sampah') }}"
                                class="btn btn-outline-secondary rounded-pill px-4">

                                Ubah Data Sampah

                            </a>

                            <button type="submit"
                                class="btn btn-warning rounded-pill px-5 shadow">

                                Konfirmasi Pesanan

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@push('styles')

<style>
    .btn-check:checked+.metode-card {
        border: 2px solid #ffc107 !important;
        transform: translateY(-3px);
        transition: .2s;
    }

    .metode-card {
        transition: .2s;
    }

    .metode-card:hover {
        transform: translateY(-3px);
    }
</style>
@endpush
@endsection