{{-- resources/views/components/navbar.blade.php --}}
<nav class="navbar navbar-expand-lg fixed-top bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            <i class="bi bi-building text-primary"></i>
            Bank Digital
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                {{-- GUEST (Belum Login) --}}
                @guest
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-primary ms-2" href="/login">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-primary ms-2" href="/register">
                        <i class="bi bi-person-plus"></i> Daftar
                    </a>
                </li>
                @endguest

                {{-- NASABAH (Sudah Login) --}}
                @auth
                @php $user = auth()->user(); @endphp

                {{-- HANYA UNTUK NASABAH --}}
                @if($user->role == \App\Models\User::ROLE_NASABAH)
                <li class="nav-item">
                    <a class="nav-link" href="/dashboard">
                        <i class="bi bi-house"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/profil">
                        <i class="bi bi-person"></i> Profil
                    </a>
                </li>

                {{-- Profile Dropdown --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> {{ $user->name }}
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/profil">Profil</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="/logout" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
                @endif
                @endauth
            </ul>
        </div>
    </div>
</nav>