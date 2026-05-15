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

                    <form id="step3-form" method="POST" action="{{ route('penjemputan.store.step3') }}">
                        @csrf

                        {{-- ================= ARMADA ================= --}}
                        <div class="mb-5">
                            <h5 class="mb-3">Pilih Armada</h5>

                            {{-- FILTER ARMADA --}}
                            <div class="mb-3 d-flex gap-2 flex-wrap" id="armadaFilter">

                                <button type="button" class="btn btn-primary btn-sm filter-btn active" data-filter="all">
                                    Semua
                                </button>

                                <button type="button" class="btn btn-outline-primary btn-sm filter-btn" data-filter="pick up">
                                    Pick Up
                                </button>

                                <button type="button" class="btn btn-outline-primary btn-sm filter-btn" data-filter="roda tiga">
                                    Roda Tiga
                                </button>

                                <button type="button" class="btn btn-outline-primary btn-sm filter-btn" data-filter="motor">
                                    Motor
                                </button>

                            </div>

                            <div class="row g-3" id="armadaContainer">

                                @foreach($armadas as $index => $armada)
                                <div class="col-6 col-md-6 col-lg-4 armada-item {{ $index >= 6 ? 'd-none extra-armada' : '' }}"
                                    data-type="{{ strtolower($armada->jenis_armada) }}">

                                    <div class="card armada-card h-100 selectable-card"
                                        data-id="{{ $armada->id }}"
                                        data-tarif="{{ $armada->tarif_per_km }}">

                                        <div class="check-icon">✔</div>

                                        <img src="{{ $armada->url_foto ?? asset('images/no-image.png') }}"
                                            class="card-img-top armada-img">

                                        <div class="card-body">
                                            <h6 class="fw-bold">{{ $armada->jenis_armada }}</h6>
                                            <small class="text-muted">{{ $armada->plat_nomor }}</small>

                                            <div class="mt-2">
                                                <span class="badge bg-info">
                                                    {{ $armada->kapasitas }} kemasan
                                                </span>
                                            </div>

                                            <div class="mt-2 fw-bold text-success">
                                                Rp {{ number_format($armada->tarif_per_km) }}/km
                                            </div>

                                            <input type="radio"
                                                name="id_armada"
                                                id="armada{{ $armada->id }}"
                                                value="{{ $armada->id }}"
                                                class="d-none">
                                        </div>
                                    </div>

                                </div>
                                @endforeach

                            </div>

                            @if($armadas->count() > 6)
                            <button type="button" class="btn btn-outline-primary btn-sm mt-3" id="toggleArmada">
                                Lihat semua armada
                            </button>
                            @endif
                        </div>


                        {{-- ================= EXTRA ================= --}}
                        <div class="mb-4">
                            <h5 class="mb-3">Perlengkapan Tambahan</h5>

                            <div class="row g-3" id="extraContainer">

                                @foreach($extras as $index => $extra)
                                <div class="col-12 col-md-6 extra-item {{ $index >= 2 ? 'd-none extra-hidden' : '' }}">

                                    <div class="extra-row">

                                        <div class="extra-info">
                                            <div class="extra-name">{{ $extra->nama }}</div>
                                            <div class="extra-sub">Tambahan layanan</div>
                                        </div>

                                        <div class="qty-control">

                                            <button type="button" class="qty-btn minus">-</button>

                                            <input type="number"
                                                class="qty-input"
                                                name="pesanan_items[{{ $extra->id }}][kuantitas]"
                                                min="0"
                                                value="0">

                                            <button type="button" class="qty-btn plus">+</button>

                                        </div>

                                    </div>

                                </div>
                                @endforeach

                            </div>

                            @if($extras->count() > 2)
                            <button type="button" class="btn btn-outline-warning btn-sm mt-3" id="toggle_extra">
                                Lihat semua perlengkapan
                            </button>
                            @endif
                        </div>


                        {{-- ================= ESTIMASI ================= --}}
                        <div class="card border-0 shadow-sm estimation-card">

                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-calculator me-2"></i>Estimasi Biaya
                            </div>

                            <div class="card-body">

                                <div class="row text-center g-3">

                                    {{-- JARAK --}}
                                    <div class="col-6">
                                        <div class="estimation-box">
                                            <div class="estimation-icon text-primary">
                                                <i class="fas fa-route"></i>
                                            </div>
                                            <div class="estimation-label">Jarak</div>
                                            <div class="estimation-value" id="jarak-display">{{ $jarak }} km</div>
                                            <div id="app-data" data-jarak="{{ $jarak }}"></div>
                                        </div>
                                    </div>

                                    {{-- ONGKOS --}}
                                    <div class="col-6">
                                        <div class="estimation-box">
                                            <div class="estimation-icon text-success">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </div>
                                            <div class="estimation-label">Ongkos</div>
                                            <div class="estimation-value text-success fw-bold" id="ongkos-display">
                                                Rp 0
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>

                    </form>

                </div>

                <!-- footer -->
                <div class="card-footer bg-light">
                    <div class="card-footer d-flex gap-3 justify-content-center">
                        <a href="{{ route('penjemputan.step2') }}" class="btn btn-secondary">Kembali</a>
                        <button class="btn btn-primary" id="nextStep3">Selanjutnya</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* milih estimasi */
    .estimation-card {
        border-radius: 14px;
        overflow: hidden;
    }

    .estimation-box {
        padding: 12px;
        border-radius: 12px;
        background: #f8f9fa;
        transition: .2s;
    }

    .estimation-box:hover {
        transform: translateY(-2px);
        background: #f1f5ff;
    }

    .estimation-icon {
        font-size: 20px;
        margin-bottom: 6px;
    }

    .estimation-label {
        font-size: 12px;
        color: #888;
    }

    .estimation-value {
        font-size: 16px;
        font-weight: 600;
    }

    /* milih extra dibawah */
    .extra-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 14px;
        border: 1px solid #eee;
        border-radius: 12px;
        background: #fff;
        transition: .2s;
    }

    .extra-row:hover {
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.06);
    }

    .extra-name {
        font-weight: 600;
    }

    .extra-sub {
        font-size: 12px;
        color: #888;
    }

    .qty-control {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .qty-btn {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        border: 1px solid #ddd;
        background: #f8f9fa;
        cursor: pointer;
    }

    .qty-input {
        width: 45px;
        text-align: center;
        border: 1px solid #ddd;
        border-radius: 6px;
    }

    /* milih armada dibawah */

    .filter-btn {
        border-radius: 20px;
        padding: 4px 14px;
    }

    .armada-card {
        cursor: pointer;
        transition: .2s;
        border: 2px solid transparent;
        position: relative;
    }

    .armada-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, .1);
    }

    .armada-card.selected {
        border-color: #0d6efd;
        background: #f0f6ff;
    }

    .check-icon {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #0d6efd;
        color: white;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: none;
        font-size: 12px;
        align-items: center;
        justify-content: center;
    }

    .armada-card.selected .check-icon {
        display: flex;
    }

    .armada-img {
        height: 160px;
        object-fit: cover;
    }

    /* Extra card */
    .extra-card {
        border: 1px solid #eee;
        border-radius: 10px;
    }
</style>
@endpush

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ================= TOGGLE EXTRA =================
        const toggle_extra = document.getElementById('toggle_extra');

        if (toggle_extra) {
            toggle_extra.addEventListener('click', function() {

                document.querySelectorAll('.extra-hidden').forEach(el => {
                    el.classList.toggle('d-none');
                });

                this.innerText =
                    this.innerText.includes('Lihat semua') ?
                    'Sembunyikan' :
                    'Lihat semua perlengkapan';
            });
        }


        // ================= QTY CONTROL =================
        document.querySelectorAll('.extra-row').forEach(row => {

            const input = row.querySelector('.qty-input');
            const plus = row.querySelector('.plus');
            const minus = row.querySelector('.minus');

            plus.addEventListener('click', () => {
                input.value = parseInt(input.value || 0) + 1;
            });

            minus.addEventListener('click', () => {
                if (parseInt(input.value) > 0) {
                    input.value = parseInt(input.value) - 1;
                }
            });

        });

        // ================= ARMADA FILTER =================
        const filterButtons = document.querySelectorAll('.filter-btn');
        const armadaItems = document.querySelectorAll('.armada-item');

        filterButtons.forEach(btn => {
            btn.addEventListener('click', function() {

                // active state button
                filterButtons.forEach(b => {
                    b.classList.remove('btn-primary');
                    b.classList.add('btn-outline-primary');
                });

                this.classList.add('btn-primary');
                this.classList.remove('btn-outline-primary');

                const filter = this.dataset.filter;

                armadaItems.forEach(item => {

                    const type = item.dataset.type;

                    if (filter === 'all' || type === filter) {
                        item.classList.remove('d-none');
                    } else {
                        item.classList.add('d-none');
                    }
                });

            });
        });

        const jarak = parseFloat(
            document.getElementById('app-data').dataset.jarak
        );
        let selectedTarif = 0;

        const ongkosDisplay = document.getElementById('ongkos-display');

        // ================= ARMADA SELECT =================
        document.querySelectorAll('.armada-card').forEach(card => {
            card.addEventListener('click', function() {

                // UI selected
                document.querySelectorAll('.armada-card')
                    .forEach(c => c.classList.remove('selected'));

                this.classList.add('selected');

                // radio sync
                const id = this.dataset.id;
                const radio = document.getElementById('armada' + id);
                if (radio) radio.checked = true;

                // ambil tarif
                selectedTarif = parseFloat(this.dataset.tarif) || 0;

                // hitung ulang
                calculateOngkos();
            });
        });

        // hitung ongkos

        function calculateOngkos() {

            if (!selectedTarif || !jarak) {
                ongkosDisplay.innerText = 'Rp 0';
                return;
            }

            const ongkos = Math.ceil((selectedTarif * jarak) / 100) * 100;

            ongkosDisplay.innerText =
                'Rp ' + ongkos.toLocaleString('id-ID');
        }

        // ================= TOGGLE ARMADA =================
        const toggleArmada = document.getElementById('toggleArmada');

        if (toggleArmada) {
            toggleArmada.addEventListener('click', function() {

                document.querySelectorAll('.extra-armada').forEach(el => {
                    el.classList.toggle('d-none');
                });

                this.innerText =
                    this.innerText.includes('Lihat semua') ?
                    'Sembunyikan' :
                    'Lihat semua armada';
            });
        }

        // ================= NEXT =================
        document.getElementById('nextStep3').addEventListener('click', function() {
            document.getElementById('step3-form').submit();
        });

        calculateOngkos();
    });
</script>
@endpush