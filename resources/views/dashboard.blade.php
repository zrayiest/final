@extends('layouts.app')

@push('styles')
<style>
    .carousel-item img {
        height: 200px;
        object-fit: cover;
        border-radius: 15px;
    }

    .btn-action {
        padding: 2rem 1rem;
        border-radius: 15px;
        font-weight: bold;
        transition: transform 0.2s;
    }

    .btn-action:active {
        transform: scale(0.95);
    }

    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }
</style>
@endpush

@section('content')


<div class="container py-4">
    <div id="heroCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner shadow-sm rounded-4">
            <div class="carousel-item active">
                <img src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?auto=format&fit=crop&w=800&q=80" class="d-block w-100" alt="Banner 1">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Informasi Operasional</h5>
                    <p>Layanan tetap buka selama hari libur nasional.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1604187351574-c75ca79f5807?auto=format&fit=crop&w=800&q=80" class="d-block w-100" alt="Banner 2">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Promo Setoran</h5>
                    <p>Dapatkan poin ganda untuk setoran mandiri minggu ini.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1604187351574-c75ca79f5807?auto=format&fit=crop&w=800&q=80" class="d-block w-100" alt="Banner 2">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Setoran Mandiri</h5>
                    <p>Slot setor diperbanyak untuk setoran mandiri minggu ini.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6">
            <a href="{{ route('penjemputan.jadwal') }}" class="btn btn-primary w-100 btn-action shadow d-flex flex-column align-items-center justify-content-center">
                <i class="bi bi-truck fs-1 mb-2"></i>
                <span>Minta Penjemputan</span>
            </a>
        </div>
        <div class="col-6">
            <a href="{{ route('setor.mandiri.jadwal') }}" class="btn btn-success w-100 btn-action shadow d-flex flex-column align-items-center justify-content-center">
                <i class="bi bi-box-seam fs-1 mb-2"></i>
                <span>Setor Mandiri</span>
            </a>
        </div>
    </div>

    <div class="card card-custom mb-4">
        <div class="card-body">
            <h5 class="card-title fw-bold mb-3"><i class="bi bi-calendar3 me-2 text-primary"></i>Jadwal Operasional</h5>
            <div class="d-flex justify-content-between border-bottom py-2">
                <span>Senin - Jumat</span>
                <span class="fw-semibold">08.00 - 16.00</span>
            </div>
            <div class="d-flex justify-content-between py-2">
                <span>Sabtu</span>
                <span class="fw-semibold">08.00 - 12.00</span>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-body">
            <h5 class="card-title fw-bold mb-3"><i class="bi bi-question-circle me-2 text-primary"></i>FAQ (Tanya Jawab)</h5>
            <div class="accordion accordion-flush" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed px-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            Bagaimana cara meminta penjemputan?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body px-0 text-muted small">
                            Klik tombol "Minta Penjemputan", tentukan lokasi, dan kurir kami akan segera datang sesuai jadwal.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed px-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            Berapa minimal berat untuk setoran?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body px-0 text-muted small">
                            Minimal setoran adalah 2 kg untuk sampah plastik dan kertas.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection