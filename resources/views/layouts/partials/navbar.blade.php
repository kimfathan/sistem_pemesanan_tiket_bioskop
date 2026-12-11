{{-- Navbar untuk halaman publik (home, daftar film, jadwal, promo) --}}
<nav class="navbar navbar-expand-lg navbar-mf sticky-top">
    <div class="container">
        <a class="navbar-brand brand-text" href="{{ route('home') }}">Multi<span>Flex</span></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('movies.*') ? 'active' : '' }}"
                        href="{{ route('movies.index') }}">Now Showing</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('showtimes.*') ? 'active' : '' }}"
                        href="{{ route('showtimes.index') }}">Jadwal</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('promos.*') ? 'active' : '' }}"
                        href="{{ route('promos.index') }}">Promo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                        href="{{ route('contact') }}">Contact</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                @auth
                    {{-- Sudah login: tampilkan tombol tiket saya dan menu user --}}
                    <a href="{{ route('booking.my') }}" class="btn-red text-white">
                        <i class="bi bi-ticket-perforated"></i> Tiket Saya
                    </a>

                    @if (auth()->user()->isStaf())
                        <a href="{{ route('admin.dashboard') }}" class="btn-outline-mf">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    @endif

                    <div class="dropdown">
                        <button class="btn-outline-mf dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <span class="dropdown-item-text text-muted-mf small">
                                    Login sebagai {{ ucfirst(auth()->user()->role) }}
                                </span>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                {{-- Form logout wajib memakai method POST + @csrf --}}
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    {{-- Belum login: tombol buy ticket membuka modal login --}}
                    <a href="{{ route('login') }}" class="btn-red text-white">
                        <i class="bi bi-ticket-perforated"></i> Buy Ticket
                    </a>
                    <a href="{{ route('login') }}" class="btn-outline-mf">
                        <i class="bi bi-person"></i> Sign In
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
