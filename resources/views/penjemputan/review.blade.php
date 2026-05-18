@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="card shadow border-0">

                {{-- HEADER --}}
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <h5 class="mb-1">
                                Penjemputan Sampah
                            </h5>

                            <small>
                                Tahap 4 dari 5 • Review & Konfirmasi
                            </small>
                        </div>

                        <span class="badge bg-light text-primary">
                            Step 4
                        </span>

                    </div>
                </div>

                {{-- FORM --}}
                <form action="{{ route('penjemputan.store.book') }}" method="POST">
                    @csrf

                    {{-- ALAMAT & JADWAL --}}
                    <div class="p-4 border-bottom">

                        <div class="row g-3">

                            {{-- ALAMAT --}}
                            <div class="col-12 col-md-6">

                                <div class="card border-0 shadow-sm h-100">

                                    <div class="card-body">

                                        <h6 class="text-muted mb-3">
                                            Alamat Penjemputan
                                        </h6>

                                        <h5 class="mb-1 text-break">
                                            {{ $alamat->inisial ?? '-' }}
                                        </h5>

                                        <p class="mb-2 text-muted small text-break">
                                            {{ $alamat->detail_jalan ?? '-' }}
                                        </p>

                                        <p class="mb-0 text-muted small text-break">
                                            {{ $alamat->patokan ?? '-' }}
                                        </p>

                                        <hr>

                                        <small class="text-success d-block">
                                            🚚 {{ $session['jarak'] ?? 0 }} km dari gudang
                                        </small>

                                    </div>

                                </div>

                            </div>

                            {{-- JADWAL --}}
                            <div class="col-12 col-md-6">

                                <div class="card border-0 shadow-sm h-100">

                                    <div class="card-body text-center d-flex flex-column justify-content-center">

                                        <h6 class="text-muted mb-3">
                                            Jadwal Penjemputan
                                        </h6>

                                        <h5 class="mb-2">
                                            {{ \Carbon\Carbon::parse($session['jadwal']['tanggal'])->format('d M Y') }}
                                        </h5>

                                        <div class="mb-3">

                                            <span class="badge bg-primary px-3 py-2">
                                                {{ \Carbon\Carbon::parse($sesi->jam_buka)->format('H:i') }}
                                                -
                                                {{ \Carbon\Carbon::parse($sesi->jam_tutup)->format('H:i') }}
                                            </span>

                                        </div>

                                        <p class="small text-muted mb-0 text-break">

                                            {{
                                                match($session['jadwal']['posisi_sampah']) {

                                                    'open' => 'Di luar rumah / tempat sampah terbuka',

                                                    'bin' => 'Dalam rumah / tempat sampah tertutup',

                                                    default => 'Tidak ada keterangan'
                                                }
                                            }}

                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- JENIS SAMPAH --}}
                    <div class="p-4 border-bottom">

                        <h6 class="mb-3 text-muted">
                            Jenis Sampah
                        </h6>

                        <div class="d-flex flex-wrap gap-2">

                            @forelse($sampahs as $sampah)

                            <span class="badge bg-light text-dark border px-3 py-2">

                                {{ $sampah->nama_sampah }}

                                <span class="text-success ms-1">
                                    Rp {{ number_format($sampah->harga) }}
                                </span>

                            </span>

                            @empty

                            <span class="text-muted">
                                Tidak ada jenis sampah
                            </span>

                            @endforelse

                        </div>

                    </div>

                    {{-- FOTO --}}
                    <div class="p-4 border-bottom">

                        <h6 class="mb-3 text-muted">
                            Foto Sampah
                        </h6>

                        @php
                        $fotos = $session['foto']['foto_sampah'] ?? [];
                        $fotos = is_array($fotos) ? $fotos : [$fotos];
                        @endphp

                        @if(count($fotos))

                        <div class="row g-2">

                            @foreach($fotos as $foto)

                            <div class="col-6 col-md-4 col-lg-3">

                                <div class="card border-0 shadow-sm">

                                    <img
                                        src="{{ asset('storage/' . $foto) }}"
                                        alt="Foto Sampah"
                                        class="img-fluid rounded"
                                        style="height: 140px; object-fit: cover;">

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

                    {{-- ARMADA & EXTRA --}}
                    <div class="p-4 border-bottom">

                        <div class="row g-3">

                            {{-- ARMADA --}}
                            <div class="col-12 col-md-6">

                                <div class="card border-0 shadow-sm h-100">

                                    <div class="card-body">

                                        <h6 class="text-muted mb-3">
                                            Armada
                                        </h6>

                                        @if($armada)

                                        <div class="d-flex align-items-center">

                                            <div>

                                                <h6 class="mb-1">
                                                    {{ $armada->jenis_armada }}
                                                </h6>

                                                <small class="text-muted">
                                                    Rp {{ number_format($armada->tarif_per_km) }}/km
                                                </small>

                                            </div>

                                        </div>

                                        @else

                                        <span class="text-muted">
                                            Belum dipilih
                                        </span>

                                        @endif

                                    </div>

                                </div>

                            </div>

                            {{-- EXTRA --}}
                            <div class="col-12 col-md-6">

                                <div class="card border-0 shadow-sm h-100">

                                    <div class="card-body">

                                        <h6 class="text-muted mb-3">
                                            Extra Items
                                        </h6>

                                        @if($extras->count())

                                        <div class="d-flex flex-column gap-2">

                                            @foreach($extras as $item)

                                            @if($item['extra'])

                                            <div class="d-flex justify-content-between align-items-center">

                                                <span>
                                                    {{ $item['extra']->nama }}
                                                </span>

                                                <span class="badge bg-info">
                                                    {{ $item['kuantitas'] }}
                                                </span>

                                            </div>

                                            @endif

                                            @endforeach

                                        </div>

                                        @else

                                        <span class="text-muted">
                                            Tidak ada extra
                                        </span>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- TOTAL --}}
                    <div class="p-4">

                        <div class="card border-0 shadow-sm">

                            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                                <div>

                                    <h6 class="text-muted mb-1">
                                        Total Estimasi Ongkos
                                    </h6>

                                    <small class="text-muted">

                                        {{
                                            ($session['ongkos_jemput'] ?? 0) > 0
                                            ? 'Sudah termasuk jarak & armada'
                                            : 'Gratis penjemputan'
                                        }}

                                    </small>

                                </div>

                                <div class="text-md-end">

                                    <h3 class="text-success mb-0">
                                        Rp {{ number_format($session['ongkos_jemput'] ?? 0) }}
                                    </h3>

                                </div>

                            </div>

                        </div>

                        {{-- METODE PENCAIRAN --}}
                        <div class="p-4 border-bottom">

                            <h6 class="text-muted mb-3">
                                Metode Pencairan <span style="color: red;"> *</span>
                            </h6>

                            <div class="card border-0 shadow-sm">

                                <div class="card-body">

                                    <div class="d-flex flex-column gap-3">

                                        {{-- TABUNGAN --}}
                                        @if(auth()->user()->no_buku_tabungan)

                                        <div class="form-check">

                                            <input
                                                class="form-check-input"
                                                type="radio"
                                                name="metode_pencairan"
                                                id="tabungan"
                                                value="tabungan"
                                                required>

                                            <label class="form-check-label" for="tabungan">

                                                <strong>Tabungan BSIS</strong>

                                                <br>

                                                <small class="text-muted">
                                                    {{ auth()->user()->no_buku_tabungan }}
                                                </small>

                                            </label>

                                        </div>

                                        @endif

                                        {{-- TRANSFER --}}
                                        @if(auth()->user()->no_rekening)

                                        <div class="form-check">

                                            <input
                                                class="form-check-input"
                                                type="radio"
                                                name="metode_pencairan"
                                                id="transfer"
                                                value="transfer"
                                                required>

                                            <label class="form-check-label" for="transfer">

                                                <strong>
                                                    Transfer {{ auth()->user()->nama_bank }}
                                                </strong>

                                                <br>

                                                <small class="text-muted">
                                                    {{ auth()->user()->no_rekening }}
                                                </small>

                                            </label>

                                        </div>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        </div>

                        {{-- BUTTON --}}
                        <div class="d-flex flex-column flex-md-row gap-3 justify-content-center pt-4">

                            <a href="{{ route('penjemputan.armada') }}"
                                class="btn btn-outline-secondary">

                                <i class="fas fa-edit me-2"></i>
                                Ubah Armada

                            </a>

                            <button type="submit"
                                class="btn btn-success">

                                <i class="fas fa-check me-2"></i>
                                Konfirmasi Pesanan

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>
@endsection