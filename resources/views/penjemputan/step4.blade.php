@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Penjemputan Sampah</h5>
                            <small>Tahap 4 dari 5 • Review & Konfirmasi</small>
                        </div>

                        <span class="badge bg-light text-primary">
                            Step 4
                        </span>
                    </div>
                </div>

                <div class="card-body p-0">
                    {{-- STEP INDICATOR --}}
                    <div class="bg-light border-bottom px-4 py-3">
                        <div class="d-flex justify-content-between small text-muted">
                            <span><i class="fas fa-check text-success me-1"></i>Alamat</span>
                            <span><i class="fas fa-check text-success me-1"></i>Sampah</span>
                            <span><i class="fas fa-check text-success me-1"></i>Armada</span>
                            <span class="fw-bold text-primary">Ringkasan</span>
                            <span class="text-muted">Konfirmasi</span>
                        </div>
                    </div>

                    {{-- ALAMAT & WAKTU --}}
                    <div class="p-4 border-bottom">
                        <h6 class="mb-3">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>
                            Alamat Penjemputan
                        </h6>
                        @if(isset($session['step1']))
                        @php
                        $alamat = \App\Models\Alamat::find($session['step1']['id_alamat']);
                        $sesi = \App\Models\Sesi::with('jadwal')->find($session['step1']['id_slot']);
                        @endphp
                        <div class="row">
                            <div class="col-md-8">
                                <div class="card border-0 bg-light">
                                    <div class="card-body p-3">
                                        <h6 class="mb-2">{{ $alamat->inisial ?? 'Alamat' }}</h6>
                                        <p class="mb-2 small">{{ $alamat->detail_jalan }}</p>
                                        <p class="mb-2 small text-muted">{{ $alamat->patokan }}</p>
                                        <small class="text-success">
                                            <i class="fas fa-ruler me-1"></i>
                                            {{ $session['jarak'] ?? 0 }} km dari gudang
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card border-0 h-100 bg-light">
                                    <div class="card-body p-3 text-center">
                                        <h6 class="mb-2">
                                            <i class="fas fa-calendar-day text-info me-1"></i>
                                            {{ $sesi->jadwal->tanggal->format('d M Y') }}
                                        </h6>
                                        <div class="mb-2">
                                            <span class="badge bg-primary">
                                                {{ \Carbon\Carbon::parse($sesi->jam_buka)->format('H:i') }} -
                                                {{ \Carbon\Carbon::parse($sesi->jam_tutup)->format('H:i') }}
                                            </span>
                                        </div>
                                        <small class="text-muted">{{ $session['step1']['posisi_sampah'] ?? 'Tidak ada keterangan' }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    {{-- JENIS SAMPAH --}}
                    <div class="p-4 border-bottom">
                        <h6 class="mb-3">
                            <i class="fas fa-trash-alt text-danger me-2"></i>
                            Jenis Sampah ({{ count($session['step2'] ?? []) }} jenis)
                        </h6>
                        @if(isset($session['step2']))
                        <div class="row g-2">
                            @foreach($session['step2'] as $id_sampah)
                            @php $sampah = \App\Models\Sampah::find($id_sampah) @endphp
                            @if($sampah)
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="card border-0 shadow-sm h-100">
                                    @if($sampah->foto_sampah)
                                    <img src="{{ asset('storage/' . $sampah->foto_sampah) }}"
                                        class="card-img-top" style="height: 100px; object-fit: cover;">
                                    @endif
                                    <div class="card-body p-3">
                                        <h6 class="card-title small mb-1">{{ $sampah->nama_sampah }}</h6>
                                        <small class="text-success fw-bold">
                                            Rp {{ number_format($sampah->harga, 0, ',', '.') }}/kg
                                        </small>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                        </div>
                        @endif
                    </div>

                    {{-- ARMADE & EXTRA --}}
                    <div class="p-4 border-bottom">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="mb-3">
                                    <i class="fas fa-truck text-warning me-2"></i>
                                    Armada
                                </h6>
                                @if(isset($session['step3']['id_armada']))
                                @php $armada = \App\Models\Armada::find($session['step3']['id_armada']) @endphp
                                @if($armada)
                                <div class="card border-0 bg-light">
                                    <div class="card-body p-3">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-truck fa-2x text-warning"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6>{{ $armada->jenis_armada }}</h6>
                                                <small class="text-muted">{{ $armada->plat_nomor }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @else
                                <span class="badge bg-secondary">Tidak dipilih</span>
                                @endif
                                @else
                                <span class="badge bg-secondary">Tidak dipilih</span>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <h6 class="mb-3">
                                    <i class="fas fa-tools text-info me-2"></i>
                                    Extra Items
                                </h6>
                                @if(isset($session['step3']['pesanan_items']) && count($session['step3']['pesanan_items']) > 0)
                                <div class="list-group list-group-sm">
                                    @foreach($session['step3']['pesanan_items'] as $item)
                                    @php $extra = \App\Models\Extra::find($item['id_extra']) @endphp
                                    @if($extra)
                                    <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                                        <small>{{ $extra->nama }}</small>
                                        <span class="badge bg-info">{{ $item['kuantitas'] }} pcs</span>
                                    </div>
                                    @endif
                                    @endforeach
                                </div>
                                @else
                                <span class="badge bg-secondary">Tidak ada</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- TOTAL BIAYA --}}
                    <div class="p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5>Total Estimasi Ongkos</h5>
                                <small class="text-muted">
                                    {{ $session['ongkos_jemput'] ?? 0 > 0 ? 'Ongkos jemput + extra' : 'Gratis penjemputan' }}
                                </small>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <h2 class="text-success mb-0">
                                    Rp {{ number_format($session['ongkos_jemput'] ?? 0, 0, ',', '.') }}
                                </h2>
                                <small class="text-success fw-bold">
                                    {{ $session['ongkos_jemput'] ?? 0 > 0 ? 'Dapat berubah saat validasi' : 'Tidak ada biaya' }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('penjemputan.step3') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-edit me-2"></i>Ubah Data
                        </a>
                        <a href="{{ route('penjemputan.step5') }}" class="btn btn-success btn-lg px-5">
                            <i class="fas fa-check me-2"></i>Konfirmasi Pesanan
                        </a>
                    </div>
                    <div class="text-center mt-3 small text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Ongkos dapat berubah sesuai armada aktual yang digunakan
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .step-indicator span {
        position: relative;
    }

    .step-indicator span:not(:last-child)::after {
        content: '—';
        position: absolute;
        right: -15px;
        top: 50%;
        transform: translateY(-50%);
    }
</style>
@endsection