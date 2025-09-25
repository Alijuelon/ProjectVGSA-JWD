<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow" id="adminNavbar">
    <div class="container-fluid">
        <button class="btn btn-sm btn-outline-light d-lg-none me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas">
            <i class="fas fa-bars"></i>
        </button>

        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/2.jpg') }}" alt="Xtend Integrasi Logo" style="height: 38px;" class="me-2">
            <span class="text-white d-none d-sm-inline">Admin Panel</span>
        </a>

        <div class="ms-auto d-flex align-items-center">
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user-circle fs-3 me-2"></i>
                    <strong class="d-none d-sm-inline">{{ Auth::user()->name }}</strong>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end text-small shadow" aria-labelledby="dropdownUser1">
                    <li>
                        <h6 class="dropdown-header">{{ Auth::user()->name }}</h6>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="fas fa-user-circle me-2"></i>Profil
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i>Sign out
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>


<style>
    :root {
        --primary-color: #0a1930;
        /* Digunakan untuk background dropdown */
        --accent-color: #00aaff;
        /* Digunakan untuk hover atau highlight */
        --dark-bg: #212529;
    }

    .navbar {
        transition: all 0.3s ease;
    }

    /* Navbar Brand Styling */
    .navbar-brand {
        display: flex;
        align-items: center;
    }

    .navbar-brand img {
        height: 38px;
        /* Tinggi disesuaikan dengan logo bulat */
        transition: transform 0.3s ease;
    }

    .navbar-brand img:hover {
        transform: scale(1.05);
    }

    /* Dropdown Styling */
    .dropdown-menu {
        border: none;
        border-radius: 0.5rem;
        backdrop-filter: blur(5px);
        background-color: var(--primary-color);
    }

    .dropdown-item {
        color: rgba(255, 255, 255, 0.85);
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .dropdown-item:hover {
        background-color: var(--accent-color);
        color: white;
    }

    .dropdown-item.text-danger:hover {
        background-color: #dc3545;
        color: white;
    }

    .dropdown-header {
        color: rgba(255, 255, 255, 0.6);
    }

    /* Menghapus Custom styling untuk user profile image */
    /* Ikon user Font Awesome akan menggunakan warna text-white dari link induknya */

</style>
