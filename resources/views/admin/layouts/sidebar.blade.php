<style>
    /* 1. PERBAIKAN SCROLLBAR & TINGGI */
    #sidebarMenu {
        /* Hitung tinggi: 100% layar dikurangi tinggi navbar (56px) */
        height: calc(100vh - 56px);
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: thin;
        /* Untuk Firefox */
        scrollbar-color: #444 #212529;
        transition: all 0.3s;
    }

    /* Custom Scrollbar untuk Chrome, Edge, & Safari */
    #sidebarMenu::-webkit-scrollbar {
        width: 6px;
    }

    #sidebarMenu::-webkit-scrollbar-track {
        background: #212529;
    }

    #sidebarMenu::-webkit-scrollbar-thumb {
        background: #444;
        border-radius: 10px;
    }

    /* 2. HOVER & ACTIVE STATE */
    .nav-link {
        transition: 0.2s;
        border-radius: 6px;
        margin-bottom: 2px;
    }

    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
    }

    /* Gaya saat menu diklik (Active) */
    .nav-link.active {
        background-color: rgba(255, 255, 255, 0.15) !important;
        border-left: 4px solid #0d6efd;
        padding-left: 10px !important;
        font-weight: 500;
    }

    /* Gaya Indikator untuk Parent (Data Master) saat terbuka */
    .menu-toggle[aria-expanded="true"] {
        background-color: rgba(255, 255, 255, 0.05);
        border-left: 4px solid #0d6efd;
        padding-left: 10px;
    }

    /* Tambahan agar menu terakhir tidak nempel ke bawah banget */
    .sidebar-content {
        padding-bottom: 100px;
    }
</style>

<div class="collapse d-md-block bg-dark text-white p-3 position-fixed"
    id="sidebarMenu"
    style="width: 250px; top:56px; left:0; z-index:1000;">

    <div class="sidebar-content">
        <ul class="nav flex-column">

            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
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
                {{-- Logika aria-expanded: otomatis true jika kita di halaman sampah --}}
                <a class="nav-link text-white menu-toggle {{ request()->routeIs('sampah.*') ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse"
                    href="#dataMasterMenu"
                    role="button"
                    aria-expanded="{{ request()->routeIs('sampah.*') ? 'true' : 'false' }}">
                    Data Master
                </a>

                {{-- Logika class show: otomatis terbuka jika menu di dalamnya aktif --}}
                <div class="collapse {{ request()->routeIs('sampah.*') ? 'show' : '' }}" id="dataMasterMenu">
                    <ul class="list-unstyled ps-2">

                        <!-- Header Kategori 1 -->
                        <li class="text-secondary mt-3 mb-2 ms-3 fw-bold text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">
                            Data Operasional
                        </li>

                        <li>
                            <a href="{{ route('sampah.index')}}"
                                class="nav-link text-white ps-3 {{ request()->routeIs('sampah.*') ? 'active' : '' }}"
                                style="font-size: 0.95rem;">
                                Daftar Sampah
                            </a>
                        </li>
                        <li><a href="{{ route('jadwal.index') }}" class="nav-link text-white ps-3 {{ request()->routeIs('jadwal.*') ? 'active' : '' }}" style="font-size: 0.95rem;">Jadwal & Sesi</a></li>
                        <li><a href="{{ route('armada.index') }}" class="nav-link text-white ps-3 {{ request()->routeIs('armada.*') ? 'active' : '' }}" style="font-size: 0.95rem;">Data Armada</a></li>
                        <li><a href="{{ route('extra.index') }}" class="nav-link text-white ps-3 {{ request()->routeIs('extra.*') ? 'active' : '' }}" style="font-size: 0.95rem;">Perlengkapan</a></li>
                        <li><a href="#" class="nav-link text-white ps-3" style="font-size: 0.95rem;">Laporan</a></li>
                        <li><a href="#" class="nav-link text-white ps-3" style="font-size: 0.95rem;">SDM</a></li>

                        <!-- Header Kategori 2 -->
                        <li class="text-secondary mt-4 mb-2 ms-3 fw-bold text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">
                            Manajemen Konten
                        </li>

                        <li><a href="{{ route('info.index')}}" class="nav-link text-white ps-3 {{ request()->routeIs('info.*') ? 'active' : ''}}" style="font-size: 0.95rem;">Info</a></li>
                        <li><a href="{{ route('faq.index')}}" class="nav-link text-white ps-3 {{ request()->routeIs('faq.*') ? 'active' : ''}}" style="font-size: 0.95rem;">FAQ</a></li>

                    </ul>
                </div>
            </li>

        </ul>
    </div>
</div>