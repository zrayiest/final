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
                <li><a class="dropdown-item" href="#">Profile</a></li>
                <li><a class="dropdown-item" href="#">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>