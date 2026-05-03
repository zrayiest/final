@extends('admin.layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .card-hover {
        transition: all .3s cubic-bezier(.4, 0, .2, 1);
    }

    .card-hover:hover {
        transform: translateY(-.5rem);
        box-shadow: 0 .75rem 2rem rgba(0, 0, 0, .15) !important;
    }

    .gradient-text {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .chart-placeholder {
        background-image:
            linear-gradient(45deg, #f8f9fa 25%, transparent 25%),
            linear-gradient(-45deg, #f8f9fa 25%, transparent 25%),
            linear-gradient(45deg, transparent 75%, #f8f9fa 75%),
            linear-gradient(-45deg, transparent 75%, #f8f9fa 75%);
        background-size: 20px 20px;
        background-position: 0 0, 0 10px, 10px -10px, -10px 0;
    }
</style>
@endpush

@section('content')
<div class="row g-3 mb-4 pb-3 border-bottom border-light">
    <div class="col">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <div>
                <h1 class="h2 fw-bold mb-1 gradient-text">Pusat Kendali</h1>
                <p class="text-muted mb-0">Dashboard operasional real-time</p>
            </div>
            <div class="ms-auto text-end">
                <div class="text-muted small">{{ now()->translatedFormat('d F Y') }}</div>
                <div class="h5 fw-semibold text-dark" id="currentTime">{{ now()->format('H:i:s') }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="row g-4 mb-5">
    <!-- Total Pesanan -->
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
        <div class="card card-hover border-0 shadow h-100 rounded-3 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 me-3 flex-shrink-0">
                        <i class="bi bi-cart-check fs-1"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Total Pesanan</h6>
                        <h2 class="fw-bold text-dark mb-1">1,284</h2>
                        <div class="text-success small d-flex align-items-center">
                            <i class="bi bi-arrow-up me-1"></i>
                            <span>+12% dari kemarin</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Nasabah Aktif -->
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
        <div class="card card-hover border-0 shadow h-100 rounded-3 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3 me-3 flex-shrink-0">
                        <i class="bi bi-people fs-1"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Nasabah Aktif</h6>
                        <h2 class="fw-bold text-dark mb-1">10,423</h2>
                        <div class="text-success small d-flex align-items-center">
                            <i class="bi bi-arrow-up me-1"></i>
                            <span>+8% bulanan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Sampah -->
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
        <div class="card card-hover border-0 shadow h-100 rounded-3 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3 me-3 flex-shrink-0">
                        <i class="bi bi-recycle fs-1"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Total Sampah</h6>
                        <h2 class="fw-bold text-dark mb-1">24.6 <small class="fs-6">Ton</small></h2>
                        <div class="text-success small d-flex align-items-center">
                            <i class="bi bi-arrow-up me-1"></i>
                            <span>+25% mingguan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pendapatan -->
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
        <div class="card card-hover border-0 shadow h-100 rounded-3 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info rounded-3 p-3 me-3 flex-shrink-0">
                        <i class="bi bi-cash-coin fs-1"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Pendapatan</h6>
                        <h2 class="fw-bold text-dark mb-1">Rp152<small class="fs-6">jt</small></h2>
                        <div class="text-success small d-flex align-items-center">
                            <i class="bi bi-arrow-up me-1"></i>
                            <span>+18% bulanan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts & Armada -->
<div class="row g-4 mb-5">
    <div class="col-xl-8 col-lg-12">
        <div class="card card-hover border-0 shadow h-100 rounded-3 overflow-hidden">
            <div class="card-header bg-transparent border-0 pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-bold mb-0">📈 Tren Pesanan 30 Hari</h5>
                    <select class="form-select form-select-sm w-auto rounded-pill shadow-sm">
                        <option>7 Hari</option>
                        <option selected>30 Hari</option>
                        <option>90 Hari</option>
                    </select>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="chart-placeholder d-flex align-items-center justify-content-center text-center rounded-3 p-5 bg-light" style="height: 20rem;">
                    <div>
                        <i class="bi bi-graph-up display-1 text-muted opacity-25 mb-3 d-block"></i>
                        <h6 class="text-muted mb-1">Chart Placeholder</h6>
                        <small class="text-muted">Ready for Chart.js / ApexCharts</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-12">
        <div class="card card-hover border-0 shadow h-100 rounded-3 overflow-hidden">
            <div class="card-header bg-transparent border-0 pb-0">
                <div class="d-flex justify-content-between align-items-start">
                    <h5 class="card-title fw-bold mb-0">🚚 Status Armada</h5>
                    <span class="badge bg-success rounded-pill fs-6 mt-1 px-3 py-2">3/5 Ready</span>
                </div>
            </div>
            <div class="card-body p-0 pt-3">
                <div class="list-group list-group-flush">
                    <div class="list-group-item px-3 py-3 border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-20 text-success rounded-circle p-2 me-3 fs-5">
                                    <i class="bi bi-truck"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">Truck A-01</div>
                                    <small class="text-muted">5 Ton</small>
                                </div>
                            </div>
                            <span class="badge bg-success rounded-pill px-3 py-1 fw-semibold">Ready</span>
                        </div>
                    </div>
                    <div class="list-group-item px-3 py-3 border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="bg-danger bg-opacity-20 text-danger rounded-circle p-2 me-3 fs-5">
                                    <i class="bi bi-truck"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">Truck B-02</div>
                                    <small class="text-muted">On Duty</small>
                                </div>
                            </div>
                            <span class="badge bg-danger rounded-pill px-3 py-1 fw-semibold">Active</span>
                        </div>
                    </div>
                    <div class="list-group-item px-3 py-3 border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-20 text-success rounded-circle p-2 me-3 fs-5">
                                    <i class="bi bi-motorcycle"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">Motor C-01</div>
                                    <small class="text-muted">500kg</small>
                                </div>
                            </div>
                            <span class="badge bg-success rounded-pill px-3 py-1 fw-semibold">Ready</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pending Table -->
<div class="card card-hover border-0 shadow rounded-3 overflow-hidden">
    <div class="card-header bg-transparent border-0 pb-0">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title fw-bold mb-0">⏳ Menunggu Validasi</h5>
            <a href="#" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">
                <i class="bi bi-arrow-right me-2"></i>Kelola
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="80">ID</th>
                        <th width="220">Nasabah</th>
                        <th width="140">Waktu</th>
                        <th width="100">Kategori</th>
                        <th width="80">Berat</th>
                        <th class="text-center" width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>#ORD-8821</strong></td>
                        <td>
                            <div class="fw-semibold">Budi Santoso</div>
                            <small class="text-muted d-block">Jl. Merdeka 12</small>
                        </td>
                        <td>
                            <div class="fw-semibold text-primary">08:45</div>
                            <small class="text-muted">2 menit lalu</small>
                        </td>
                        <td><span class="badge bg-info rounded-pill px-3 py-1">Kertas</span></td>
                        <td><strong class="text-success">15kg</strong></td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <button class="btn btn-outline-success rounded-pill px-3 py-1">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                                <button class="btn btn-outline-primary rounded-pill px-3 py-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#ORD-8822</strong></td>
                        <td>
                            <div class="fw-semibold">Siti Aminah</div>
                            <small class="text-muted d-block">Kp. Cipayung</small>
                        </td>
                        <td>
                            <div class="fw-semibold text-primary">09:12</div>
                            <small class="text-muted">15 menit lalu</small>
                        </td>
                        <td><span class="badge bg-warning text-dark rounded-pill px-3 py-1">Plastik</span></td>
                        <td><strong class="text-success">8.5kg</strong></td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <button class="btn btn-outline-success rounded-pill px-3 py-1">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                                <button class="btn btn-outline-primary rounded-pill px-3 py-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#ORD-8823</strong></td>
                        <td>
                            <div class="fw-semibold">Ahmad Fauzi</div>
                            <small class="text-muted d-block">Perum Bumi Asri</small>
                        </td>
                        <td>
                            <div class="fw-semibold text-primary">09:30</div>
                            <small class="text-muted">30 menit lalu</small>
                        </td>
                        <td><span class="badge bg-success rounded-pill px-3 py-1">Organik</span></td>
                        <td><strong class="text-success">22kg</strong></td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <button class="btn btn-outline-success rounded-pill px-3 py-1">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                                <button class="btn btn-outline-primary rounded-pill px-3 py-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let timeInterval;

    function updateTime() {
        const now = new Date();
        document.getElementById('currentTime').textContent =
            now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
    }
    updateTime();
    timeInterval = setInterval(updateTime, 1000);

    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            clearInterval(timeInterval);
        } else {
            updateTime();
            timeInterval = setInterval(updateTime, 1000);
        }
    });
</script>
@endpush