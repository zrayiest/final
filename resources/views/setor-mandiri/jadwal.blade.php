@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- HEADER --}}
            <div class="card border-0 shadow-lg overflow-hidden">

                <div class="bg-warning text-dark py-4 px-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <h4 class="fw-bold mb-1">
                                Penjemputan Sampah
                            </h4>

                            <small>
                                Tahap 1 dari 4 • Alamat Depot & Jadwal
                            </small>
                        </div>

                        <span class="badge bg-dark text-warning px-3 py-2">
                            Step 1
                        </span>

                    </div>

                </div>

                {{-- FORM --}}
                <form action="{{ route('setor.mandiri.jadwal.store') }}" method="POST">
                    @csrf

                    <div class="card-body p-4 p-lg-5">

                        {{-- LOKASI --}}
                        <div class="mb-5">

                            <div class="d-flex align-items-center mb-4">

                                <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3 shadow"
                                    style="width:55px; height:55px;">

                                    <i class="fas fa-map-marker-alt"></i>

                                </div>

                                <div>

                                    <h5 class="fw-bold mb-1">
                                        Lokasi Setor
                                    </h5>

                                    <small class="text-muted">
                                        Tujuan pengantaran sampah
                                    </small>

                                </div>

                            </div>

                            <div class="card border-0 bg-warning bg-opacity-10 shadow-sm">

                                <div class="card-body">

                                    <h5 class="fw-bold text-dark mb-2">
                                        {{ $profil->nama_instansi }}
                                    </h5>

                                    <p class="text-secondary mb-0">
                                        {{ $profil->alamat }}
                                    </p>

                                </div>

                            </div>

                        </div>

                        {{-- PILIH JADWAL --}}
                        <div class="mb-4">

                            <div class="d-flex align-items-center mb-4">

                                <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3 shadow"
                                    style="width:55px; height:55px;">

                                    <i class="fas fa-calendar-alt"></i>

                                </div>

                                <div>

                                    <h5 class="fw-bold mb-1">
                                        Jadwal Setor Mandiri <span style="color: red;"> *</span>
                                    </h5>

                                    <small class="text-muted">
                                        Pilih tanggal dan sesi setor mandiri
                                    </small>

                                </div>

                            </div>

                            {{-- ACCORDION --}}
                            <div class="accordion" id="jadwalAccordion">

                                @foreach ($kalender as $item)

                                <div class="accordion-item border-0 shadow-sm rounded-4 overflow-hidden mb-3">

                                    {{-- HEADER --}}
                                    <h2 class="accordion-header"
                                        id="heading{{ $loop->index }}">

                                        <button
                                            class="accordion-button collapsed fw-semibold
                                            {{ $item['disabled'] ? 'bg-light text-muted' : 'bg-warning bg-opacity-10 text-dark' }}"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#collapse{{ $loop->index }}"
                                            required>

                                            <div class="d-flex flex-column">

                                                <span>

                                                    <i class="fas fa-calendar-day me-2"></i>

                                                    {{ \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('d F Y') }}

                                                </span>

                                                <small class="mt-1">

                                                    {{ $item['hari'] }}

                                                </small>

                                            </div>

                                        </button>

                                    </h2>

                                    {{-- BODY --}}
                                    <div id="collapse{{ $loop->index }}"
                                        class="accordion-collapse collapse"
                                        data-bs-parent="#jadwalAccordion">

                                        <div class="accordion-body">

                                            {{-- LIBUR --}}
                                            @if ($item['disabled'])

                                            <div class="alert alert-light border rounded-4 mb-0 text-muted">

                                                <i class="fas fa-circle-xmark me-2 text-danger"></i>

                                                Tidak ada jadwal tersedia

                                            </div>

                                            @else

                                            <div class="row g-3">

                                                @foreach ($item['sesis'] as $sesi)

                                                <div class="col-md-6">

                                                    <label class="jadwal-card card border-0 shadow-sm h-100">

                                                        {{-- RADIO --}}
                                                        <input
                                                            type="radio"
                                                            name="id_sesi"
                                                            value="{{ $sesi['id_sesi'] }}"
                                                            class="d-none radio-jadwal"
                                                            required>

                                                        {{-- TANGGAL --}}
                                                        <input
                                                            type="radio"
                                                            name="tanggal"
                                                            value="{{ $item['tanggal'] }}"
                                                            class="d-none tanggal-radio">

                                                        <div class="card-body p-4">

                                                            <div class="d-flex justify-content-between align-items-start mb-3">

                                                                <div>

                                                                    <h6 class="fw-bold mb-1">
                                                                        Sesi {{ $loop->iteration }}
                                                                    </h6>

                                                                    <small class="text-muted">
                                                                        Jadwal Setor
                                                                    </small>

                                                                </div>

                                                                <div class="check-icon">

                                                                    <i class="fas fa-check-circle"></i>

                                                                </div>

                                                            </div>

                                                            <div class="jadwal-time">

                                                                <i class="fas fa-clock me-2 text-warning"></i>

                                                                {{ \Carbon\Carbon::parse($sesi['jam_buka'])->format('H:i') }}
                                                                -
                                                                {{ \Carbon\Carbon::parse($sesi['jam_tutup'])->format('H:i') }}

                                                            </div>

                                                        </div>

                                                    </label>

                                                </div>

                                                @endforeach

                                            </div>

                                            @endif

                                        </div>

                                    </div>

                                </div>

                                @endforeach

                            </div>

                        </div>

                        {{-- BUTTON --}}
                        <div class="d-flex justify-content-between mt-5">

                            <a href="{{ route('penjemputan.jadwal') }}"
                                class="btn btn-outline-secondary px-4 rounded-pill">

                                <i class="fas fa-arrow-left me-2"></i>
                                Kembali

                            </a>

                            <button type="submit"
                                class="btn btn-warning px-5 rounded-pill shadow">

                                Selanjutnya
                                <i class="fas fa-arrow-right ms-2"></i>

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .accordion-button {
        box-shadow: none !important;
        padding: 1rem 1.25rem;
    }

    .accordion-button:not(.collapsed) {
        background: rgba(255, 193, 7, 0.15);
        color: #212529;
    }

    .jadwal-card {
        cursor: pointer;
        border-radius: 18px;
        transition: all .25s ease;
        overflow: hidden;
    }

    .jadwal-card:hover {
        transform: translateY(-4px);
    }

    .jadwal-time {
        background: rgba(255, 193, 7, 0.1);
        padding: 12px;
        border-radius: 12px;
        font-weight: 600;
        color: #555;
    }

    .check-icon {
        font-size: 1.4rem;
        color: #d1d1d1;
        transition: .2s;
    }

    .radio-jadwal:checked~.card-body {
        background: #ffc107;
        color: #212529;
    }

    .radio-jadwal:checked~.card-body .jadwal-time {
        background: rgba(255, 255, 255, 0.5);
        color: #212529;
    }

    .radio-jadwal:checked~.card-body .text-muted {
        color: #212529 !important;
    }

    .radio-jadwal:checked~.card-body .check-icon {
        color: #212529;
    }
</style>
@endpush

@push('script')
<script>
    document.querySelectorAll('.radio-jadwal').forEach((radio) => {

        radio.addEventListener('change', function() {

            document.querySelectorAll('.tanggal-radio')
                .forEach(el => el.checked = false);

            this.parentElement
                .querySelector('.tanggal-radio')
                .checked = true;

        });

    });
</script>
@endpush