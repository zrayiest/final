@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow">

                {{-- HEADER --}}
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Penjemputan Sampah</h5>
                            <small>Tahap 2 dari 5 • Pilih Kategori Sampah</small>
                        </div>
                        <span class="badge bg-light text-primary">Step 2</span>
                    </div>
                </div>

                {{-- BODY --}}
                <div class="card-body">

                    <form id="step2-form" method="POST" action="{{ route('penjemputan.store.sampah') }}">
                        @csrf

                        {{-- DATA APP --}}
                        <div id="app-data"
                            data-selected-sampahs='@json(old("sampahs", []))'
                            style="display:none;">
                        </div>

                        <div class="row">
                            @foreach($sampahs as $sampah)
                            <div class="col-6 col-sm-6 col-md-3 mb-3">
                                <div class="card sampah-card h-100 {{ in_array($sampah->id, old('sampahs', [])) ? 'border-success bg-light' : '' }}"
                                    data-id="{{ $sampah->id }}">

                                    <img src="{{ $sampah->url_foto }}"
                                        class="card-img-top"
                                        style="height: 150px; object-fit: cover;">

                                    <div class="card-body d-flex flex-column">
                                        <h6 class="card-title">{{ $sampah->nama_sampah }}</h6>

                                        <div class="mt-auto">
                                            <span class="badge bg-success">
                                                Rp {{ number_format($sampah->harga, 0, ',', '.') }}/kg
                                            </span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            @endforeach
                        </div>

                        {{ $sampahs->links() }}

                        <div id="selected-count" class="mt-2 small text-muted">
                            Belum ada sampah dipilih
                        </div>

                    </form>
                </div>

                {{-- FOOTER --}}
                <div class="card-footer bg-light">
                    <div class="card-footer d-flex gap-3 justify-content-center">
                        <a href="{{ route('penjemputan.jadwal') }}" class="btn btn-secondary">
                            Sebelumnya
                        </a>

                        <button type="button" onclick="submitStep2()" class="btn btn-primary" id="nextBtn" disabled>
                            Selanjutnya <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- STYLE --}}
<style>
    @media (max-width: 576px) {
        .sampah-card img {
            height: 110px !important;
        }

        .card-title {
            font-size: 13px;
        }
    }
</style>

{{-- SCRIPT --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const appData = document.getElementById('app-data');
        let selectedSampahs = JSON.parse(appData.dataset.selectedSampahs || '[]');

        // klik card
        document.querySelectorAll('.sampah-card').forEach(card => {
            card.addEventListener('click', function() {

                const id = parseInt(this.dataset.id, 10);
                const index = selectedSampahs.indexOf(id);

                if (index > -1) {
                    selectedSampahs.splice(index, 1);
                    this.classList.remove('border-success', 'bg-light');
                } else {
                    selectedSampahs.push(id);
                    this.classList.add('border-success', 'bg-light');
                }

                updateUI();
            });
        });

        function updateUI() {
            const countEl = document.getElementById('selected-count');
            const nextBtn = document.getElementById('nextBtn');

            if (selectedSampahs.length > 0) {
                countEl.textContent = `${selectedSampahs.length} jenis sampah dipilih`;
                countEl.className = 'mt-2 small text-success';
                nextBtn.disabled = false;
            } else {
                countEl.textContent = 'Belum ada sampah dipilih';
                countEl.className = 'mt-2 small text-muted';
                nextBtn.disabled = true;
            }
        }

        window.submitStep2 = function() {
            const form = document.getElementById('step2-form');

            // hapus input lama
            form.querySelectorAll('input[name="sampahs[]"]').forEach(el => el.remove());

            // bikin input array Laravel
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