<nav class="navbar navbar-dark bg-primary fixed-top">
    <div class="container-fluid">

        <button class="btn btn-light d-md-none" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#sidebarMenu">
            ☰
        </button>

        <span class="navbar-brand ms-2">Admin Panel</span>

        <div class="dropdown">
            <a class="text-white dropdown-toggle text-decoration-none" href="#" role="button" data-bs-toggle="dropdown">
                {{ Auth::user()->name }}
            </a>

            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('profil.index') }}">Profile</a></li>
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button class="dropdown-item" type="submit">Logout</button>
                </form>
            </ul>
        </div>
    </div>
</nav>