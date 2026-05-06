<style>
    /* Hover effect */
    .nav-link {
        transition: 0.2s;
        border-radius: 6px;
    }

    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
    }

    /* ACTIVE MENU */
    .nav-link.active {
        background-color: rgba(255, 255, 255, 0.15);
        border-left: 4px solid #0d6efd;
        padding-left: 10px;
        font-weight: 500;
    }

    /* Parent aktif (Data Master kebuka) */
    .menu-toggle[aria-expanded="true"] {
        border-left: 4px solid #0d6efd;
        padding-left: 10px;
        font-weight: 500;
    }
</style>

<div class="collapse d-md-block bg-dark text-white p-3 vh-100 position-fixed"
    id="sidebarMenu"
    style="width: 250px; top:56px; left:0; z-index:1000;">

    <ul class="nav flex-column">

        <li class="nav-item">
            <a href="#" class="nav-link text-white">Dashboard</a>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link text-white">Pesanan</a>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link text-white">Manajemen Rute</a>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link text-white">Transaksi</a>
        </li>

        <!-- DATA MASTER -->
        <li class="nav-item">
            <a class="nav-link text-white menu-toggle"
                data-bs-toggle="collapse"
                href="#dataMasterMenu"
                role="button"
                aria-expanded="false"> <!-- kasih true kalau mau default kebuka -->

                Data Master
            </a>

            <div class="collapse" id="dataMasterMenu">
                <ul class="list-unstyled ps-2">

                    <li class="text-white mt-2 small">Data Operasional</li>
                    <li><a href="#" class="nav-link text-white ps-3">Daftar Sampah</a></li>
                    <li><a href="#" class="nav-link text-white ps-3">Jadwal & Sesi</a></li>
                    <li><a href="#" class="nav-link text-white ps-3">Data Armada</a></li>
                    <li><a href="#" class="nav-link text-white ps-3">Perlengkapan</a></li>
                    <li><a href="#" class="nav-link text-white ps-3">Laporan</a></li>

                    <li class="text-white mt-3 small">Manajemen Konten</li>
                    <li><a href="#" class="nav-link text-white ps-3">Info</a></li>
                    <li><a href="#" class="nav-link text-white ps-3">FAQ</a></li>

                </ul>
            </div>
        </li>

    </ul>
</div>


<!-- <a href="{{ route('faq.index') }}"
    class="nav-link text-white ps-3 {{ request()->routeIs('faq.*') ? 'active' : '' }}">
    FAQ
</a> -->