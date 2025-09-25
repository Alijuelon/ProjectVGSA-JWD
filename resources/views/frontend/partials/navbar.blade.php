<nav class="navbar navbar-expand-lg fixed-top" id="main-navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('logo/Artboard-9-copy-300x57.png') }}" alt="Xtend Integrasi Indonesia Logo" style="height: 40px;">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        @auth
        <div class="d-flex align-items-center order-lg-3 d-lg-block ms-auto me-3 me-lg-0">
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="dropdownUser2" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user-circle fs-5 me-1 text-primary"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end text-small shadow border-0" aria-labelledby="dropdownUser2">
                    <li>
                        <a href="{{ route('client.dashboard') }}" class="dropdown-header">{{ Auth::user()->name }}</a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">Sign out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
        @endauth

        <div class="collapse navbar-collapse order-lg-2" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="fas fa-home me-1"></i>Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('f.products') ? 'active' : '' }}" href="{{ route('f.products') }}">
                        <i class="fas fa-box-open me-1"></i>Produk Kami
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('f.contact') ? 'active' : '' }}" href="{{ route('f.contact') }}">
                        <i class="fas fa-headset me-1"></i>Kontak
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs(['f.profile', 'f.clients', 'f.gallery']) ? 'active' : '' }}" href="#" id="tentangDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-info-circle me-1"></i>Tentang Kami
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="tentangDropdown">
                        <li><a class="dropdown-item {{ request()->routeIs('f.profile') ? 'active' : '' }}" href="{{ route('f.profile') }}">Profil Perusahaan</a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('f.clients') ? 'active' : '' }}" href="{{ route('f.clients') }}">Daftar Klien</a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('f.gallery') ? 'active' : '' }}" href="{{ route('f.gallery') }}">Galeri Foto</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs(['f.articles', 'f.events', 'login']) ? 'active' : '' }}" href="#" id="lainnyaDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-ellipsis-h me-1"></i>Lainnya
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="lainnyaDropdown">
                        <li><a class="dropdown-item {{ request()->routeIs('f.articles') ? 'active' : '' }}" href="{{ route('f.articles') }}">Artikel</a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('f.events') ? 'active' : '' }}" href="{{ route('f.events') }}">Event</a></li>
                        @guest
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-2"></i>Login Klien</a></li>
                        @endguest
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
