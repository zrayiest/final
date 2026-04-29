<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pusat Kendali</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            height: 100vh;
            width: 260px;
            position: fixed;
            left: 0;
            top: 0;
            background-color: #2c3e50;
            color: white;
            z-index: 1000;
        }

        .main-content {
            margin-left: 260px;
            padding: 2rem;
        }

        /* Card Styles */
        .stat-card {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Table & Layout */
        .card-container {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
            }

            .sidebar span {
                display: none;
            }

            .main-content {
                margin-left: 70px;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar d-flex flex-column p-3">
        <h4 class="text-center mb-4 py-3 border-bottom"><span>ADMIN PANEL</span></h4>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item mb-2">
                <a href="#" class="nav-link active text-white bg-primary">
                    <i class="bi bi-speedometer2 me-2"></i> <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item mb-2 text-white-50">
                <a href="#" class="nav-link text-white"><i class="bi bi-truck me-2"></i> <span>Penjadwalan</span></a>
            </li>
            <li class="nav-item mb-2 text-white-50">
                <a href="#" class="nav-link text-white"><i class="bi bi-people me-2"></i> <span>Nasabah</span></a>
            </li>
            <li class="nav-item mb-2 mt-auto">
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="nav-link text-white btn btn-link p-0 border-0 text-start w-100">
                        <i class="bi bi-box-arrow-right me-2"></i> <span>Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>

    <main class="main-content">
        <div class="container-fluid">
            <h2 class="fw-bold mb-4">Pusat Kendali Operasional</h2>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card stat-card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-box bg-primary-subtle text-primary me-3"><i class="bi bi-cart-check fs-4"></i></div>
                            <div>
                                <p class="text-muted mb-0">Total Pesanan</p>
                                <h4 class="fw-bold mb-0">128</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-box bg-success-subtle text-success me-3"><i class="bi bi-person-heart fs-4"></i></div>
                            <div>
                                <p class="text-muted mb-0">Nasabah Aktif</p>
                                <h4 class="fw-bold mb-0">1,042</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-box bg-warning-subtle text-warning me-3"><i class="bi bi-recycle fs-4"></i></div>
                            <div>
                                <p class="text-muted mb-0">Berat Sampah</p>
                                <h4 class="fw-bold mb-0">2.4 Ton</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-box bg-info-subtle text-info me-3"><i class="bi bi-cash-stack fs-4"></i></div>
                            <div>
                                <p class="text-muted mb-0">Dana Cair</p>
                                <h4 class="fw-bold mb-0">Rp 15.2jt</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                    <div class="card-container h-100">
                        <h5 class="fw-bold mb-3">Tren Pesanan (7 Hari Terakhir)</h5>
                        <div style="height: 300px; background: #f8f9fa; border-radius: 8px;" class="d-flex align-items-center justify-content-center border-dashed">
                            <span class="text-muted">[ Area Visualisasi Grafik ]</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card-container h-100">
                        <h5 class="fw-bold mb-3">Ketersediaan Armada</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div><i class="bi bi-truck me-2 text-success"></i> Truck A-01</div>
                                <span class="badge bg-success">Tersedia</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div><i class="bi bi-truck me-2 text-danger"></i> Truck B-02</div>
                                <span class="badge bg-danger">Beroperasi</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div><i class="bi bi-truck me-2 text-success"></i> Motor Tiga Roda C-01</div>
                                <span class="badge bg-success">Tersedia</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="card-container">
                <h5 class="fw-bold mb-3">Menunggu Validasi</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID Pesanan</th>
                                <th>Nama Nasabah</th>
                                <th>Waktu Masuk</th>
                                <th>Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#ORD-8821</td>
                                <td>Budi Santoso</td>
                                <td>08:45 WIB</td>
                                <td>Sampah Kertas</td>
                                <td><button class="btn btn-sm btn-outline-primary">Validasi & Jadwalkan</button></td>
                            </tr>
                            <tr>
                                <td>#ORD-8822</td>
                                <td>Siti Aminah</td>
                                <td>09:12 WIB</td>
                                <td>Sampah Plastik</td>
                                <td><button class="btn btn-sm btn-outline-primary">Validasi & Jadwalkan</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>