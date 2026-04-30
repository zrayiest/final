@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Pilih Jenis Sampah</h4>
                    <small>Tahap 2/5</small>
                </div>
                <div class="card-body">
                    <form id="step2-form" method="POST">
                        @csrf
                        @method('POST')

                        {{-- DATA ATTRIBUTE UNTUK JAVASCRIPT --}}
                        <div id="app-data"
                            data-selected-sampahs="{{ json_encode(old('sampahs', [])) }}"
                            data-route="{{ route('penjemputan.store.step2') }}"
                            style="display: none;"></div>

                        <div class="row">
                            @foreach($sampahs as $sampah)
                            <div class="col-md-3 col-sm-6 mb-3">
                                <div class="card sampah-card h-100 {{ in_array($sampah->id, old('sampahs', [])) ? 'border-success bg-light' : '' }}"
                                    data-id="{{ $sampah->id }}">
                                    @if($sampah->foto_sampah)
                                    <img src="{{ asset('storage/' . $sampah->foto_sampah) }}" class="card-img-top" style="height: 150px; object-fit: cover;">
                                    @endif
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="card-title">{{ $sampah->nama_sampah }}</h6>
                                        <div class="mt-auto">
                                            <span class="badge bg-success">Rp {{ number_format($sampah->harga, 0, ',', '.') }}/kg</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        {{ $sampahs->links() }}
                    </form>
                </div>
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('penjemputan.step1') }}" class="btn btn-secondary">Sebelumnya</a>
                        <button type="button" onclick="submitStep2()" class="btn btn-primary" id="nextBtn" disabled>
                            Selanjutnya <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                    <div id="selected-count" class="mt-2 small text-muted">Belum ada sampah dipilih</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // AMBIL DATA DARI HTML ATTRIBUTE (100% SAFE)
        const appData = document.getElementById('app-data');
        let selectedSampahs = JSON.parse(appData.dataset.selectedSampahs || '[]');

        // EVENT LISTENER UNTUK KARTU SAMPah
        document.querySelectorAll('.sampah-card').forEach(card => {
            card.addEventListener('click', function() {
                const id = parseInt(this.dataset.id);
                const index = selectedSampahs.indexOf(id);

                if (index > -1) {
                    // HAPUS dari selection
                    selectedSampahs.splice(index, 1);
                    this.classList.remove('border-success', 'bg-light');
                } else {
                    // TAMBAH ke selection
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

            // HAPUS input lama jika ada
            const oldInput = form.querySelector('input[name="sampahs"]');
            if (oldInput) oldInput.remove();

            // BUAT input hidden baru
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'sampahs';
            input.value = JSON.stringify(selectedSampahs);
            form.appendChild(input);

            // SUBMIT FORM
            form.submit();
        }

        // INIT UI
        updateUI();
    });
</script>
@endsection