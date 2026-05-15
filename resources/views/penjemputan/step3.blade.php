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
                            <small>Tahap 3 dari 5 • Pilih Armada & Perlengkapan</small>
                        </div>

                        <span class="badge bg-light text-primary">
                            Step 3
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    {{-- SESSION DATA ATTRIBUTE --}}
                    @php
                    $sessionData = [
                    'jarak' => $session['jarak'] ?? 0,
                    'step3' => $session['step3'] ?? [],
                    'step1' => $session['step1'] ?? []
                    ];
                    @endphp

                    <div id="app-data"
                        data-session="{{ json_encode($sessionData) }}"
                        data-route="{{ route('penjemputan.store.step3') }}"
                        style="display: none;"></div>

                    {{-- Session Info --}}
                    @if(isset($session['step1']))
                    <div class="alert alert-info">
                        <h6><i class="fas fa-map-marker-alt me-2"></i>Alamat:
                            {{ Alamat::find($session['step1']['id_alamat'])?->inisial ?? 'Loading...' }}
                        </h6>
                        <small>Jarak: {{ $session['jarak'] ?? 0 }} km</small>
                    </div>
                    @endif

                    <form id="step3-form" method="POST">
                        @csrf
                        @method('POST')

                        {{-- ARMADE --}}
                        <div class="mb-5">
                            <h5 class="mb-3">
                                <i class="fas fa-truck text-primary me-2"></i>Pilih Armada
                            </h5>

                            @if($armadas->count() > 0)
                            <div class="row g-3">

                                @foreach($armadas as $armada)
                                <div class="col-6 col-md-6 col-lg-4">

                                    <div class="card armada-card h-100 selectable-card position-relative
                                        {{ ($session['step3']['id_armada'] ?? old('id_armada')) == $armada->id ? 'selected' : '' }}"
                                        data-id="{{ $armada->id }}"
                                        data-tarif="{{ $armada->tarif_per_km }}">

                                        <!-- CHECK ICON -->
                                        <div class="check-icon position-absolute top-0 end-0 p-2">
                                            <i class="fas fa-check-circle"></i>
                                        </div>

                                        <!-- IMAGE -->
                                        @if($armada->foto_armada)
                                        <img src="{{ $armada->url_foto }}"
                                            class="card-img-top"
                                            alt="{{ $armada->jenis_kendaraan }}"
                                            style="height: 180px; object-fit: cover;">
                                        @else
                                        <img src="{{ asset('images/no-image.png') }}"
                                            class="card-img-top"
                                            style="height: 180px; object-fit: cover;">
                                        @endif

                                        <div class="card-body">

                                            <h6 class="card-title fw-bold">
                                                {{ $armada->jenis_kendaraan }}
                                            </h6>

                                            <p class="card-text small mb-2 text-muted">
                                                <i class="fas fa-hashtag me-1"></i>
                                                {{ $armada->plat_nomor }}
                                            </p>

                                            <div class="mb-2">
                                                <span class="badge bg-info">
                                                    <i class="fas fa-boxes me-1"></i>
                                                    {{ $armada->kapasitas }} kemasan
                                                </span>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center">

                                                <span class="fw-bold text-success tarif-display">
                                                    Rp {{ number_format($armada->tarif_per_km, 0, ',', '.') }}/km
                                                </span>

                                                <!-- RADIO HIDDEN (UX ONLY) -->
                                                <input class="form-check-input armada-radio d-none"
                                                    type="radio"
                                                    name="id_armada"
                                                    id="armada{{ $armada->id }}"
                                                    value="{{ $armada->id }}"
                                                    {{ ($session['step3']['id_armada'] ?? old('id_armada')) == $armada->id ? 'checked' : '' }}>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                                @endforeach

                            </div>
                            @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                Belum ada armada tersedia
                            </div>
                            @endif

                            {{ $armadas->links() }}
                        </div>

                        {{-- EXTRA PERLENGKAPAN --}}
                        <h5 class="mb-3">
                            <i class="fas fa-tools text-warning me-2"></i>Perlengkapan Tambahan
                            <span class="badge bg-light text-dark ms-2">(Opsional)</span>
                        </h5>

                        @if($extras->count() > 0)
                        <div class="row g-3 mb-4">
                            @foreach($extras as $extra)
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="card extra-card h-100 p-3 border-start border-warning border-4">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">{{ $extra->nama }}</h6>
                                            <small class="text-muted">Tambahan untuk penjemputan</small>
                                        </div>
                                        <div class="input-group input-group-sm" style="max-width: 120px;">
                                            <input type="number"
                                                class="form-control extra-qty"
                                                name="pesanan_items[{{ $extra->id }}][kuantitas]"
                                                min="0" max="10"
                                                value="{{ old('pesanan_items.' . $extra->id . '.kuantitas', 0) }}"
                                                placeholder="0">
                                            <span class="input-group-text">pcs</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="alert alert-secondary">
                            Belum ada perlengkapan tambahan
                        </div>
                        @endif

                        {{-- Estimasi Biaya --}}
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0"><i class="fas fa-calculator me-2"></i>Estimasi Biaya</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <small class="text-muted">Jarak</small>
                                        <div class="h5 mb-0" id="jarak-display">-</div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Ongkos</small>
                                        <div class="h5 mb-0 text-success" id="ongkos-display">Rp 0</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('penjemputan.step2') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Sebelumnya
                        </a>
                        <button type="button" class="btn btn-primary px-4" id="nextStep3">
                            <i class="fas fa-arrow-right me-2"></i>Selanjutnya
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .armada-card {
        cursor: pointer;
        transition: 0.2s ease;
        border: 2px solid transparent;
    }

    .armada-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
    }

    .armada-card.selected {
        border: 2px solid #0d6efd;
        background: #f0f6ff;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
    }

    .check-icon {
        display: none;
        color: #0d6efd;
        font-size: 1.5rem;
    }

    .armada-card.selected .check-icon {
        display: block;
    }
</style>
@endpush

@push('script')


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 🔥 DATA DARI HTML ATTRIBUTE - 100% SAFE
        const appData = document.getElementById('app-data');
        const sessionData = JSON.parse(appData.dataset.session || '{}');

        let currentJarak = parseFloat(sessionData.jarak) || 0;
        let currentOngkos = 0;
        let selectedArmadaId = sessionData.step3.id_armada || null;

        // UPDATE DISPLAY JARAK
        document.getElementById('jarak-display').textContent =
            currentJarak.toFixed(1) + ' km';

        // ARMADE RADIO CHANGE
        document.querySelectorAll('.armada-radio').forEach(radio => {
            radio.addEventListener('change', function() {
                selectedArmadaId = this.value;
                calculateOngkos();
            });
        });

        // EXTRA QUANTITY CHANGE (FUTURE)
        document.querySelectorAll('.extra-qty').forEach(input => {
            input.addEventListener('input', function() {
                // Handle extra calculation later
            });
        });

        function calculateOngkos() {
            const selectedArmadaId = document.querySelector('input[name="id_armada"]:checked')?.value;

            if (selectedArmadaId) {
                // ✅ FIXED - Tambah headers CSRF
                fetch(`/api/armada/${selectedArmadaId}/tarif?jarak=${currentJarak}`, {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('ongkos-display').textContent = data.formatted;
                        }
                    })
                    .catch(error => {
                        console.error('Ongkos error:', error);
                        document.getElementById('ongkos-display').textContent = 'Rp 0';
                    });
            } else {
                document.getElementById('ongkos-display').textContent = 'Rp 0';
            }
        }

        // NEXT BUTTON
        document.getElementById('nextStep3').addEventListener('click', function() {
            const form = document.getElementById('step3-form');
            form.action = appData.dataset.route;
            form.submit();
        });

        // INIT
        calculateOngkos();

        document.querySelectorAll('.armada-card').forEach(card => {
            card.addEventListener('click', function() {

                // reset semua
                document.querySelectorAll('.armada-card').forEach(c => {
                    c.classList.remove('selected');
                });

                // set selected
                this.classList.add('selected');

                // sync radio
                const id = this.dataset.id;
                const radio = document.getElementById('armada' + id);

                if (radio) {
                    radio.checked = true;
                }
            });
        });
    });
</script>
@endpush