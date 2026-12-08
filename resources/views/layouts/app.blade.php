<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Temu.in - Lost & Found UPNVJ')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/temuin.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-upnvj sticky-top py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-white me-4" href="{{ url('/') }}">
            <span class="brand-mark"><i class="bi bi-search-heart"></i></span>
            <div class="lh-1">
                <div style="font-size: 1rem;">Temu.in</div>
                <small class="fw-normal text-white-50" style="font-size: 0.65rem; letter-spacing: 0.5px;">LOST &amp; FOUND UPNVJ</small>
            </div>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto align-items-lg-center gap-1 mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                        <i class="bi bi-house-door me-1"></i>Beranda
                    </a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                            <i class="bi bi-grid me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('my-reports*') || request()->is('reports/create') ? 'active' : '' }}" href="{{ url('/my-reports') }}">
                            <i class="bi bi-journal-text me-1"></i>Laporan Saya
                        </a>
                    </li>
                    @if (Route::has('claims.incoming') || Route::has('claims.mine'))
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->is('claims*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-inbox me-1"></i>Klaim
                            </a>
                            <ul class="dropdown-menu shadow-sm border-0">
                                @if (Route::has('claims.incoming'))
                                    <li>
                                        <a class="dropdown-item {{ request()->is('claims/incoming') ? 'active' : '' }}" href="{{ route('claims.incoming') }}">
                                            <i class="bi bi-box-arrow-in-down me-2"></i>Klaim Masuk
                                        </a>
                                    </li>
                                @endif
                                @if (Route::has('claims.mine'))
                                    <li>
                                        <a class="dropdown-item {{ request()->is('claims/mine') ? 'active' : '' }}" href="{{ route('claims.mine') }}">
                                            <i class="bi bi-send-check me-2"></i>Klaim Saya
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-lg-center flex-column flex-lg-row gap-2 mt-2 mt-lg-0">
                @auth
                    @if (Route::has('reports.create'))
                        <a class="btn btn-warning btn-sm text-dark px-3" href="{{ route('reports.create') }}">
                            <i class="bi bi-plus-lg me-1"></i>Buat Laporan
                        </a>
                    @endif

                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-white" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5"></i>
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li>
                                <a class="dropdown-item" href="{{ url('/profile') }}">
                                    <i class="bi bi-person me-2"></i>Profil Saya
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ url('/logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a class="nav-link" href="{{ url('/login') }}">Login</a>
                    <a class="btn btn-warning btn-sm text-dark px-3" href="{{ url('/register') }}">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-1"></i>Periksa kembali isian berikut:</div>
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="border-top bg-white py-3 mt-auto">
    <div class="container text-center text-muted small">
        &copy; {{ date('Y') }} <strong>Temu.in</strong> &mdash; Lost &amp; Found Kampus UPN &ldquo;Veteran&rdquo; Jakarta
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/temuin.js') }}"></script>
</body>
</html>