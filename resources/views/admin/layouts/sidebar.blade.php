@php
$masterActive =
request()->routeIs('sampah.*') ||
request()->routeIs('jadwal.*') ||
request()->routeIs('armada.*') ||
request()->routeIs('extra.*') ||
request()->routeIs('info.*') ||
request()->routeIs('faq.*') ||
request()->routeIs('petugas.*') ||
request()->routeIs('nasabah.*');
@endphp

<style>
    #sidebarMenu {
        height: calc(100vh - 56px);
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: thin;
        scrollbar-color: #444 #212529;
    }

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

    .nav-link {
        transition: 0.2s;
        border-radius: 6px;
        margin-bottom: 2px;
    }

    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
    }

    .nav-link.active {
        background-color: rgba(255, 255, 255, 0.15) !important;
        border-left: 4px solid #0d6efd;
        padding-left: 10px !important;
        font-weight: 500;
    }

    .menu-toggle[aria-expanded="true"] {
        background-color: rgba(255, 255, 255, 0.05);
        border-left: 4px solid #0d6efd;
        padding-left: 10px;
    }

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
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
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
                    aria-expanded="{{ $masterActive ? 'true' : 'false' }}">
                    Data Master
                </a>

                <div class="collapse {{ $masterActive ? 'show' : '' }}" id="dataMasterMenu">
                    <ul class="list-unstyled ps-2">

                        <li class="text-secondary mt-3 mb-2 ms-3 fw-bold text-uppercase"
                            style="font-size: 0.85rem; letter-spacing: 1px;">
                            Data Operasional
                        </li>

                        <li>
                            <a href="{{ route('sampah.index') }}"
                                class="nav-link text-white ps-3 {{ request()->routeIs('sampah.*') ? 'active' : '' }}">
                                Daftar Sampah
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('jadwal.index') }}"
                                class="nav-link text-white ps-3 {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                                Jadwal & Sesi
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('armada.index') }}"
                                class="nav-link text-white ps-3 {{ request()->routeIs('armada.*') ? 'active' : '' }}">
                                Data Armada
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('extra.index') }}"
                                class="nav-link text-white ps-3 {{ request()->routeIs('extra.*') ? 'active' : '' }}">
                                Perlengkapan
                            </a>
                        </li>

                        <li>
                            <a href="#" class="nav-link text-white ps-3">
                                Laporan
                            </a>
                        </li>

                        <li class="text-secondary mt-4 mb-2 ms-3 fw-bold text-uppercase"
                            style="font-size: 0.85rem; letter-spacing: 1px;">
                            Manajemen User
                        </li>

                        <li>
                            <a href="{{ route('petugas.index') }}"
                                class="nav-link text-white ps-3 {{ request()->routeIs('petugas.*') ? 'active' : '' }}">
                                Petugas
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('nasabah.index') }}"
                                class="nav-link text-white ps-3 {{ request()->routeIs('nasabah.*') ? 'active' : '' }}">
                                Nasabah
                            </a>
                        </li>

                        <li class="text-secondary mt-4 mb-2 ms-3 fw-bold text-uppercase"
                            style="font-size: 0.85rem; letter-spacing: 1px;">
                            Manajemen Konten
                        </li>

                        <li>
                            <a href="{{ route('info.index') }}"
                                class="nav-link text-white ps-3 {{ request()->routeIs('info.*') ? 'active' : '' }}">
                                Info
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('faq.index') }}"
                                class="nav-link text-white ps-3 {{ request()->routeIs('faq.*') ? 'active' : '' }}">
                                FAQ
                            </a>
                        </li>

                    </ul>
                </div>
            </li>

        </ul>
    </div>
</div>