{{-- resources/views/components/navbar.blade.php --}}

<nav class="navbar navbar-expand-lg fixed-top bg-white shadow-sm border-bottom">
    <div class="container">

        {{-- BRAND --}}
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="/">
            <span>Bank Keliling BSIS</span>
        </a>

        {{-- TOGGLER --}}
        <button class="navbar-toggler border-0 shadow-none"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- MENU --}}
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                {{-- ========================= --}}
                {{-- BELUM LOGIN --}}
                {{-- ========================= --}}
                @guest

                <li class="nav-item">
                    <a class="btn btn-primary px-3 mt-2 {{ request()->is('login') ? 'active fw-semibold text-primary' : '' }}"
                        href="{{ url('/login') }}">

                        Login
                    </a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-outline-primary px-3 mt-2"
                        href="{{ url('/register') }}">

                        Daftar
                    </a>
                </li>

                @endguest

                {{-- ========================= --}}
                {{-- SUDAH LOGIN --}}
                {{-- ========================= --}}
                @auth

                @php
                $user = auth()->user();
                @endphp

                {{-- DASHBOARD --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('dashboard') ? 'active fw-semibold text-primary' : '' }}"
                        href="{{ url('/dashboard') }}">

                        Dashboard
                    </a>
                </li>

                {{-- PESANAN --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('pesanan*') ? 'active fw-semibold text-primary' : '' }}"
                        href="{{ url('/pesanan') }}">

                        Pesanan Saya
                    </a>
                </li>

                {{-- PROFIL --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('akun*') ? 'active fw-semibold text-primary' : '' }}"
                        href="{{ route('akun.index') }}">

                        Profil
                    </a>
                </li>

                {{-- DROPDOWN USER --}}
                <li class="nav-item dropdown ms-lg-2">

                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown">

                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                            style="width:32px;height:32px;font-size:14px;">

                            {{ strtoupper(substr($user->name, 0, 1)) }}

                        </div>

                        <span>{{ $user->name }}</span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                        <li>
                            <form method="POST"
                                action="{{ url('/logout') }}">
                                @csrf

                                <button type="submit"
                                    class="dropdown-item text-danger">

                                    Logout
                                </button>
                            </form>
                        </li>

                    </ul>

                </li>

                @endauth

            </ul>

        </div>
    </div>
</nav>