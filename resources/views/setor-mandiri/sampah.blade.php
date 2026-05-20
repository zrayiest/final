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
                                Tahap 2 dari 4 • Pilih Kategori Sampah
                            </small>
                        </div>

                        <span class="badge bg-dark text-warning px-3 py-2">
                            Step 2
                        </span>

                    </div>

                </div>

                {{-- BODY --}}
                <div class="card-body p-4 p-lg-5">

                    <form id="step2-form"
                        method="POST"
                        action="{{ route('setor.mandiri.sampah.store') }}">

                        @csrf

                        {{-- DATA APP --}}
                        <div id="app-data"
                            data-selected-sampahs='@json(old("sampahs", []))'
                            style="display:none;">
                        </div>

                        {{-- TITLE --}}
                        <div class="d-flex align-items-center mb-4">

                            <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3 shadow"
                                style="width:55px; height:55px;">

                                <i class="fas fa-recycle"></i>

                            </div>

                            <div>

                                <h5 class="fw-bold mb-1">
                                    Pilih Jenis Sampah
                                </h5>

                                <small class="text-muted">
                                    Pilih satu atau lebih kategori sampah
                                </small>

                            </div>

                        </div>

                        {{-- CARD LIST --}}
                        <div class="row">

                            @foreach($sampahs as $sampah)

                            <div class="col-6 col-md-4 col-lg-3 mb-4">

                                <div class="sampah-card card border-0 shadow-sm h-100
                                    {{ in_array($sampah->id, old('sampahs', [])) ? 'selected' : '' }}"
                                    data-id="{{ $sampah->id }}">

                                    <div class="position-relative">

                                        <img src="{{ $sampah->url_foto ? asset('storage/' . $sampah->url_foto) : asset('images/no-image.png') }}"
                                            class="card-img-top"
                                            style="height: 180px; object-fit: cover;">

                                        <div class="selected-icon">

                                            <i class="fas fa-check-circle"></i>

                                        </div>

                                    </div>

                                    <div class="card-body d-flex flex-column">

                                        <h6 class="fw-bold mb-3">
                                            {{ $sampah->nama_sampah }}
                                        </h6>

                                        <div class="mt-auto">

                                            <span class="badge bg-warning text-dark px-3 py-2">
                                                Rp {{ number_format($sampah->harga, 0, ',', '.') }}/kg
                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            @endforeach

                        </div>

                        {{-- PAGINATION --}}
                        <div class="mt-3">
                            {{ $sampahs->links() }}
                        </div>

                        {{-- INFO --}}
                        <div id="selected-count"
                            class="mt-4 text-center fw-semibold text-muted">

                            Belum ada sampah dipilih

                        </div>

                    </form>

                    {{-- BUTTON --}}
                    <div class="d-flex justify-content-between align-items-center mt-5">

                        <a href="{{ route('setor.mandiri.jadwal') }}"
                            class="btn btn-outline-secondary rounded-pill px-4">

                            <i class="fas fa-arrow-left me-2"></i>
                            Ubah Jadwal

                        </a>

                        <button type="button"
                            onclick="submitStep2()"
                            class="btn btn-warning rounded-pill px-5 shadow"
                            id="nextBtn"
                            disabled>

                            Foto Sampah
                            <i class="fas fa-arrow-right ms-2"></i>

                        </button>

                    </div>

                </div>

            </div>

        </div>
    </div>

</div>

{{-- STYLE --}}
<style>
    .sampah-card {
        cursor: pointer;
        border-radius: 20px;
        overflow: hidden;
        transition: all .25s ease;
        position: relative;
    }

    .sampah-card:hover {
        transform: translateY(-6px);
    }

    .sampah-card.selected {
        border: 3px solid #ffc107 !important;
        background: rgba(255, 193, 7, 0.08);
    }

    .selected-icon {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: white;
        color: #d1d1d1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: .2s;
    }

    .sampah-card.selected .selected-icon {
        color: #ffc107;
    }

    .card-img-top {
        transition: .3s;
    }

    .sampah-card:hover .card-img-top {
        transform: scale(1.03);
    }

    @media (max-width: 576px) {

        .card-img-top {
            height: 120px !important;
        }

        .card-body h6 {
            font-size: 14px;
        }

    }
</style>

{{-- SCRIPT --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const appData = document.getElementById('app-data');
        let selectedSampahs = JSON.parse(appData.dataset.selectedSampahs || '[]');

        document.querySelectorAll('.sampah-card').forEach(card => {

            card.addEventListener('click', function() {

                const id = parseInt(this.dataset.id, 10);
                const index = selectedSampahs.indexOf(id);

                if (index > -1) {

                    selectedSampahs.splice(index, 1);
                    this.classList.remove('selected');

                } else {

                    selectedSampahs.push(id);
                    this.classList.add('selected');

                }

                updateUI();

            });

        });

        function updateUI() {

            const countEl = document.getElementById('selected-count');
            const nextBtn = document.getElementById('nextBtn');

            if (selectedSampahs.length > 0) {

                countEl.textContent = `${selectedSampahs.length} jenis sampah dipilih`;
                countEl.className = 'mt-4 text-center fw-bold text-warning';

                nextBtn.disabled = false;

            } else {

                countEl.textContent = 'Belum ada sampah dipilih';
                countEl.className = 'mt-4 text-center fw-semibold text-muted';

                nextBtn.disabled = true;

            }

        }

        window.submitStep2 = function() {

            const form = document.getElementById('step2-form');

            form.querySelectorAll('input[name="sampahs[]"]').forEach(el => el.remove());

            selectedSampahs.forEach(id => {

                const input = document.createElement('input');

                input.type = 'hidden';
                input.name = 'sampahs[]';
                input.value = id;

                form.appendChild(input);

            });

            form.submit();

        };

        updateUI();

    });
</script>
@endsection