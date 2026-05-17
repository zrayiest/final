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

                {{-- ALAMAT & WAKTU --}}
                <div class="p-4 border-bottom">
                    <div class="row g-3">

                        {{-- ALAMAT --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <h6 class="text-muted mb-3">Alamat Penjemputan</h6>

                                    <h5 class="mb-1">{{ $alamat->inisial ?? '-' }}</h5>
                                    <p class="mb-2 text-muted small">{{ $alamat->detail_jalan }}</p>
                                    <p class="mb-0 text-muted small">{{ $alamat->patokan }}</p>

                                    <hr>

                                    <small class="text-success">
                                        🚚 {{ $session['jarak'] ?? 0 }} km dari gudang
                                    </small>
                                </div>
                            </div>
                        </div>

                        {{-- WAKTU --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center">

                                    <h6 class="text-muted mb-3">Jadwal Penjemputan</h6>

                                    <h5 class="mb-2">
                                        {{ \Carbon\Carbon::parse($session['step1']['tanggal'])->format('d M Y') }}
                                    </h5>

                                    <span class="badge bg-primary mb-3">
                                        {{ \Carbon\Carbon::parse($sesi->jam_buka)->format('H:i') }}
                                        - {{ \Carbon\Carbon::parse($sesi->jam_tutup)->format('H:i') }}
                                    </span>

                                    <p class="small text-muted mb-0">
                                        {{
                            match($session['step1']['posisi_sampah']) {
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
                    <h6 class="mb-3 text-muted">Jenis Sampah</h6>

                    <div class="d-flex flex-wrap gap-2">
                        @foreach($session['step2'] as $id_sampah)
                        @php $sampah = \App\Models\Sampah::find($id_sampah) @endphp

                        @if($sampah)
                        <span class="badge bg-light text-dark border px-3 py-2">
                            {{ $sampah->nama_sampah }}
                            <span class="text-success ms-1">
                                Rp {{ number_format($sampah->harga) }}
                            </span>
                        </span>
                        @endif
                        @endforeach
                    </div>
                </div>

                {{-- FOTO SAMPAH --}}
                <div class="p-4 border-bottom">
                    <h6 class="mb-3 text-muted">Foto Sampah</h6>

                    @php
                    $fotos = $session['foto']['foto_sampah'] ?? [];
                    @endphp

                    @if(!empty($fotos))
                    <div class="row g-2">

                        {{-- kalau 1 foto (string), ubah jadi array --}}
                        @php
                        $fotos = is_array($fotos) ? $fotos : [$fotos];
                        @endphp

                        @foreach($fotos as $foto)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card border-0 shadow-sm">
                                <img src="{{ asset('storage/' . $foto) }}"
                                    class="img-fluid rounded"
                                    style="height: 140px; object-fit: cover;">
                            </div>
                        </div>
                        @endforeach

                    </div>
                    @else
                    <span class="text-muted">Tidak ada foto</span>
                    @endif
                </div>

                {{-- ARMADA & EXTRA --}}
                <div class="p-4 border-bottom">
                    <div class="row g-3">

                        {{-- ARMADA --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">

                                    <h6 class="text-muted mb-3">Armada</h6>

                                    @php
                                    $armada = \App\Models\Armada::find($session['armada']['id_armada'] ?? null);
                                    @endphp

                                    @if($armada)
                                    <div class="d-flex align-items-center">
                                        <div class="me-3 fs-3"></div>

                                        <div>
                                            <h6 class="mb-0">{{ $armada->jenis_armada }}</h6>
                                            <small class="text-muted">
                                                Rp {{ number_format($armada->tarif_per_km) }}/km
                                            </small>
                                        </div>
                                    </div>
                                    @else
                                    <span class="text-muted">Belum dipilih</span>
                                    @endif

                                </div>
                            </div>
                        </div>

                        {{-- EXTRA --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">

                                    <h6 class="text-muted mb-3">Extra Items</h6>

                                    @php $items = $session['armada']['pesanan_items'] ?? []; @endphp

                                    @if(count($items))
                                    <div class="d-flex flex-column gap-2">
                                        @foreach($items as $item)
                                        @php $extra = \App\Models\Extra::find($item['id_extra']) @endphp

                                        @if($extra)
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>{{ $extra->nama }}</span>
                                            <span class="badge bg-info">
                                                {{ $item['kuantitas'] }}
                                            </span>
                                        </div>
                                        @endif
                                        @endforeach
                                    </div>
                                    @else
                                    <span class="text-muted">Tidak ada extra</span>
                                    @endif

                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- TOTAL --}}
                <div class="p-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body d-flex justify-content-between align-items-center">

                            <div>
                                <h6 class="text-muted mb-1">Total Estimasi Ongkos</h6>
                                <small class="text-muted">
                                    {{ ($session['ongkos_jemput'] ?? 0) > 0 ? 'Sudah termasuk jarak & armada' : 'Gratis penjemputan' }}
                                </small>
                            </div>

                            <div class="text-end">
                                <h3 class="text-success mb-0">
                                    Rp {{ number_format($session['ongkos_jemput'] ?? 0) }}
                                </h3>
                            </div>

                        </div>
                    </div>
                    <div class="d-flex gap-3 justify-content-center pt-3">
                        <a href="{{ route('penjemputan.armada') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-edit me-2"></i>Ubah Armada
                        </a>
                        <a href="#" class="btn btn-success">
                            <i class="fas fa-check me-2"></i>Konfirmasi Pesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection