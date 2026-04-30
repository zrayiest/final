{{-- resources/views/pesanan-saya/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-list me-2 text-primary"></i>
            Pesanan Saya
        </h2>
        <a href="{{ route('penjemputan.step1') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Buat Pesanan Baru
        </a>
    </div>

    @if($pesanans->count() > 0)
    <div class="row g-4">
        @foreach($pesanans as $pesanan)
        <div class="col-lg-6 col-xl-4">
            <div class="card h-100 shadow-sm {{ $pesanan->status == 5 ? 'border-danger' : 'border-primary' }}">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="mb-1">#{{ $pesanan->kode_unik }}</h6>
                            <small class="text-muted">
                                {{ $pesanan->created_at->format('d M Y H:i') }}
                            </small>
                        </div>
                        @if($pesanan->status == 1)
                        <form action="{{ route('pesanan.batal', $pesanan) }}" method="POST" class="d-inline">
                            @csrf @method('POST')
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Batalkan pesanan?')">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Status</small>
                        @switch($pesanan->status)
                        @case(1)
                        <span class="badge bg-warning">Menunggu</span>
                        @break
                        @case(2)
                        <span class="badge bg-info">Divalidasi</span>
                        @break
                        @case(3)
                        <span class="badge bg-primary">Diproses</span>
                        @break
                        @case(4)
                        <span class="badge bg-success">Selesai</span>
                        @break
                        @case(5)
                        <span class="badge bg-danger">Dibatalkan</span>
                        @break
                        @endswitch
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Layanan</small>
                        <div>{{ $pesanan->tipe_layanan == 1 ? 'Penjemputan' : 'Setor Mandiri' }}</div>
                    </div>

                    @if($pesanan->alamat)
                    <div class="mb-3">
                        <small class="text-muted">Alamat</small>
                        <div>{{ $pesanan->alamat->inisial }}</div>
                    </div>
                    @endif

                    @if($pesanan->slot)
                    <div class="mb-3">
                        <small class="text-muted">Jadwal</small>
                        <div>
                            <strong>{{ $pesanan->slot->jadwal->tanggal->format('d M Y') }}</strong><br>
                            <small>{{ \Carbon\Carbon::parse($pesanan->slot->jam_buka)->format('H:i') }} -
                                {{ \Carbon\Carbon::parse($pesanan->slot->jam_tutup)->format('H:i') }}</small>
                        </div>
                    </div>
                    @endif

                    <hr class="my-3">

                    <div class="d-flex justify-content-between">
                        <small class="text-muted">Ongkos:</small>
                        <strong>Rp {{ number_format($pesanan->ongkos_jemput, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="card-footer bg-light">
                    <div class="d-grid gap-2">
                        <button class="btn btn-sm btn-outline-primary" onclick="copyKode('{{ $pesanan->kode_unik }}')">
                            <i class="fas fa-copy me-2"></i>Copy Kode {{ $pesanan->kode_unik }}
                        </button>
                        <a href="https://wa.me/?text=Pesanan%20{{ $pesanan->kode_unik }}"
                            class="btn btn-sm btn-success" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i>Share WA
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-5">
        {{ $pesanans->appends(request()->query())->links() }}
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-inbox fa-5x text-muted mb-4"></i>
        <h4 class="text-muted mb-3">Belum ada pesanan</h4>
        <p class="text-muted mb-4">Mulai buat pesanan penjemputan pertama Anda</p>
        <a href="{{ route('penjemputan.step1') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-plus me-2"></i>Buat Pesanan Pertama
        </a>
    </div>
    @endif
</div>

<script>
    function copyKode(kode) {
        navigator.clipboard.writeText(kode).then(() => {
            // Simple toast
            alert('Kode ' + kode + ' disalin!');
        });
    }
</script>
@endsection