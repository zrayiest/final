{{-- resources/views/penjemputan/step5.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="text-center mb-5">
                <div class="bg-success rounded-circle mx-auto mb-4 p-4 shadow-lg" style="width: 120px; height: 120px;">
                    <i class="fas fa-check fa-4x text-white"></i>
                </div>
                <h1 class="display-4 fw-bold text-success mb-3">Pesanan Diterima!</h1>
                <p class="lead text-muted mb-5">
                    Terima kasih telah membuat pesanan penjemputan.
                    Simpan kode unik ini untuk proses selanjutnya.
                </p>
            </div>

            <div class="card shadow-lg border-0 overflow-hidden">
                <div class="card-header bg-gradient-primary text-white py-4">
                    <h3 class="mb-0">
                        <i class="fas fa-receipt me-2"></i>
                        Detail Pesanan #{{ $kodeUnik }}
                    </h3>
                </div>

                <div class="card-body p-4">
                    {{-- KODE UNIK --}}
                    <div class="text-center mb-5 p-4 bg-light rounded-3">
                        <div class="h1 fw-bold text-primary mb-2 display-6">{{ $kodeUnik }}</div>
                        <p class="mb-0 text-muted small">Kode unik kemasan sampah</p>
                        <div class="mt-3">
                            <button class="btn btn-outline-primary btn-sm me-2" onclick="copyToClipboard('{{ $kodeUnik }}')">
                                <i class="fas fa-copy me-1"></i>Copy Kode
                            </button>
                            <button class="btn btn-success btn-sm" onclick="shareWhatsApp()">
                                <i class="fab fa-whatsapp me-1"></i>Share WA
                            </button>
                        </div>
                    </div>

                    {{-- STATUS PESANAN --}}
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="card border-start border-primary border-4 h-100">
                                <div class="card-body">
                                    <h6 class="text-primary mb-2">
                                        <i class="fas fa-clock me-2"></i>Status
                                    </h6>
                                    <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                                        <i class="fas fa-spinner fa-spin me-1"></i>Menunggu Validasi
                                    </span>
                                    <small class="d-block mt-2 text-muted">
                                        Admin akan memvalidasi dalam 24 jam
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-start border-success border-4 h-100">
                                <div class="card-body">
                                    <h6 class="text-success mb-2">
                                        <i class="fas fa-calendar-check me-2"></i>Jadwal
                                    </h6>
                                    @php
                                    $pesanan->load(['slot.jadwal', 'alamat']);
                                    @endphp
                                    <h5 class="mb-1">{{ $pesanan->slot->jadwal->tanggal->format('d M Y') }}</h5>
                                    <div class="mb-2">
                                        <span class="badge bg-info">
                                            {{ \Carbon\Carbon::parse($pesanan->slot->jam_buka)->format('H:i') }} -
                                            {{ \Carbon\Carbon::parse($pesanan->slot->jam_tutup)->format('H:i') }}
                                        </span>
                                    </div>
                                    <small class="text-muted">{{ $pesanan->alamat->inisial }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- RINGKASAN --}}
                    <div class="row g-3">
                        <div class="col-6">
                            <small class="text-muted">Tipe Layanan</small>
                            <div>{{ $pesanan->tipe_layanan == 1 ? 'Penjemputan' : 'Setor Mandiri' }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Ongkos Jemput</small>
                            <div>Rp {{ number_format($pesanan->ongkos_jemput, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Metode Pencairan</small>
                            <div>{{ $pesanan->metode_pencairan == 1 ? 'Tabungan' : 'Transfer' }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Status</small>
                            <div>
                                <span class="badge bg-warning text-dark">Pending</span>
                            </div>
                        </div>
                    </div>

                    {{-- INSTRUCTION --}}
                    <div class="alert alert-info mt-4">
                        <h6><i class="fas fa-info-circle me-2"></i>Petunjuk Pelanggan</h6>
                        <ul class="mb-0 small">
                            <li>Simpan kode unik <strong>{{ $kodeUnik }}</strong> untuk penjemputan</li>
                            <li>Siapkan sampah sesuai jenis yang dipilih</li>
                            <li>Hubungi CS jika ada perubahan: <strong>{{ $profil->kontak_cs ?? '08123456789' }}</strong></li>
                            <li>Penjemputan sesuai jadwal yang dipilih</li>
                        </ul>
                    </div>
                </div>

                <div class="card-footer bg-gradient-light border-0 text-center py-4">
                    <div class="btn-group w-100" role="group">
                        <a href="{{ route('pesanan.saya') }}" class="btn btn-outline-primary flex-fill">
                            <i class="fas fa-list me-2"></i>Lihat Pesanan Saya
                        </a>
                        <a href="{{ route('penjemputan.step1') }}" class="btn btn-success flex-fill">
                            <i class="fas fa-plus me-2"></i>Pesan Lagi
                        </a>
                    </div>
                    <div class="mt-3 small text-muted">
                        Pesanan berhasil dibuat pada {{ now()->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            // Toast notification
            const toast = document.createElement('div');
            toast.className = 'position-fixed top-0 end-0 p-3';
            toast.style.zIndex = '9999';
            toast.innerHTML = `
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>Kode disalin!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
            document.body.appendChild(toast);

            setTimeout(() => toast.remove(), 3000);
        });
    }

    function shareWhatsApp() {
        const text = `Pesanan Penjemputan BSIS\nKode: {{ $kodeUnik }}\nStatus: Menunggu Validasi\nJadwal: {{ $pesanan->slot->jadwal->tanggal->format('d M Y') }}`;
        const url = `https://wa.me/?text=${encodeURIComponent(text)}`;
        window.open(url, '_blank');
    }
</script>
@endsection