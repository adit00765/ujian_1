<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Outdoor Rental')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        .content {
            flex: 1;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('penyewaan.index') }}">
                ⛺ Outdoor Rental
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('kategori*') ? 'active fw-bold' : '' }}" href="{{ route('kategori.index') }}">Kategori Alat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('alat*') ? 'active fw-bold' : '' }}" href="{{ route('alat.index') }}">Alat Outdoor</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('penyewaan*') ? 'active fw-bold' : '' }}" href="{{ route('penyewaan.index') }}">Penyewaan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('pengembalian*') ? 'active fw-bold' : '' }}" href="{{ route('pengembalian.index') }}">Pengembalian</a>
                    </li>
                </ul>
                <style>
    /* Styling Tabel Modern */
    .table-container {
        background: #ffffff;
        border-radius: 1rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        padding: 1.5rem;
    }
    .table thead {
        background-color: #212529 !important;
        color: #ffffff;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.05rem;
    }
    .table tbody tr:hover {
        background-color: #f8f9fa;
        transition: 0.2s;
    }
    .badge-status {
        padding: 0.4rem 0.8rem;
        border-radius: 50rem;
        font-weight: 600;
        font-size: 0.75rem;
    }
</style>
                
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        <li class="nav-item me-3">
                            <span class="text-light opacity-75">Halo, <strong>{{ Auth::user()->name }}</strong></span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger px-3" onclick="return confirm('Yakin ingin keluar aplikasi?')">Logout</button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="content">
        <div class="container mt-4">
            @yield('content')
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0 small">&copy; {{ date('Y') }} Sistem Penyewaan Alat Outdoor | Aditya SMK</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>