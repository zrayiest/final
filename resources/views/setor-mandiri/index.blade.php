@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-warning text-dark text-center py-4">
                    <i class="fas fa-box-open fa-3x mb-3"></i>
                    <h2 class="mb-0">Setor Mandiri</h2>
                    <small class="opacity-75">Layanan Drop-in ke kantor BSIS</small>
                </div>

                <div class="card-body p-5">
                    <div class="text-center mb-5">
                        <i class="fas fa-map-pin fa-4x text-muted mb-4"></i>
                        <h5>Tidak perlu pilih alamat atau armada</h5>
                        <p class="text-muted">Cukup estimasi jumlah kemasan sampah</p>
                    </div>

                    <form action="{{ route('setor.mandiri.store') }}" method="POST" id="setorForm">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fs-5 fw-bold">Estimasi Kemasan Sampah</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">
                                    <i class="fas fa-hashtag"></i>
                                </span>
                                <input type="number"
                                    class="form-control text-center fs-4 fw-bold"
                                    name="estimasi_kemasan"
                                    id="kemasanInput"
                                    min="1" max="1000" required
                                    value="{{ old('estimasi_kemasan', 1) }}"
                                    placeholder="0">
                                <span class="input-group-text">kemasan</span>
                            </div>
                            <div class="form-text">
                                Maksimal 1000 kemasan per transaksi
                            </div>
                            @error('estimasi_kemasan')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-info-circle fa-2x text-info mb-3"></i>
                                <h5>Proses Cepat!</h5>
                                <ul class="list-unstyled text-start small">
                                    <li><i class="fas fa-check text-success me-2"></i>Tidak ada ongkos jemput</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Langsung setor ke kantor</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Kode unik instan</li>
                                </ul>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning btn-lg w-100 py-3 fs-4 fw-bold shadow-lg">
                            <i class="fas fa-paper-plane me-2"></i>
                            Buat Pesanan Setor Mandiri
                        </button>
                    </form>
                </div>

                <div class="card-footer text-center bg-light py-4">
                    <a href="{{ route('penjemputan.step1') }}" class="btn btn-outline-primary">
                        <i class="fas fa-truck me-2"></i>Pilih Penjemputan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection