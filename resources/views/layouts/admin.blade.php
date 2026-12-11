<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="admin-shell">

    {{-- Sidebar menu. Menu "Khusus Admin" hanya muncul untuk role admin. --}}
    <aside class="admin-sidebar">
        <div class="side-title">Multi<span>Flex</span> Admin</div>

        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Transaksi
        </a>

        <a href="{{ route('admin.tickets.index') }}" class="{{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
            <i class="bi bi-ticket-perforated"></i> Tiket & Check-in
        </a>

        <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> Laporan
        </a>

        @if (auth()->user()->isAdmin())
            <div class="section-label px-3 mt-4 mb-2">Kelola Data</div>

            <a href="{{ route('admin.movies.index') }}" class="{{ request()->routeIs('admin.movies.*') ? 'active' : '' }}">
                <i class="bi bi-film"></i> Film
            </a>
            <a href="{{ route('admin.showtimes.index') }}" class="{{ request()->routeIs('admin.showtimes.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-week"></i> Jadwal Tayang
            </a>
            <a href="{{ route('admin.studios.index') }}" class="{{ request()->routeIs('admin.studios.*') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3"></i> Studio & Kursi
            </a>
            <a href="{{ route('admin.promos.index') }}" class="{{ request()->routeIs('admin.promos.*') ? 'active' : '' }}">
                <i class="bi bi-percent"></i> Promo
            </a>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Pengguna
            </a>
        @endif

        <div class="px-3 mt-4 pt-3" style="border-top: 1px solid var(--mf-border);">
            <div class="small text-muted-mf">{{ auth()->user()->name }}</div>
            <div class="small" style="color: var(--mf-red);">Role: {{ ucfirst(auth()->user()->role) }}</div>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn-outline-mf w-100">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="admin-main">
        @yield('content')
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>

</html>
