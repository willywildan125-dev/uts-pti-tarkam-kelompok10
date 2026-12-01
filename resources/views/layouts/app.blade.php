<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rangga Wayang Cup')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .nav-tarkam { background: #1b5e2f; }
        .nav-tarkam .nav-link { color: #fff; padding: .9rem 1rem; border-bottom: 3px solid transparent; }
        .nav-tarkam .nav-link:hover { border-bottom-color: rgba(255,255,255,.5); }
        .nav-tarkam .nav-link.aktif { border-bottom-color: #fff; font-weight: 500; }
        .kartu { border: 0; border-radius: 12px; box-shadow: 0 4px 14px rgba(0,0,0,.12); }
    </style>
</head>
<body style="background:#f2f4f7">
    <nav class="navbar navbar-expand-md navbar-dark nav-tarkam py-0 mb-4">
        <div class="container">
            <a class="navbar-brand fw-normal" href="{{ route('jadwal') }}">⚽ Rangga Wayang Cup</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="menuUtama">
                <ul class="navbar-nav align-items-md-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jadwal') ? 'aktif' : '' }}"
                           href="{{ route('jadwal') }}">jadwal pertandingan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('bagan') ? 'aktif' : '' }}"
                           href="{{ route('bagan') }}">bagan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tim.index') ? 'aktif' : '' }}"
                           href="{{ route('tim.index') }}">daftar tim</a>
                    </li>

                    {{-- Ikon profil --}}
                    <li class="nav-item dropdown ms-md-3">
                        <a class="nav-link py-2" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                            </svg>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @auth
                                <li><span class="dropdown-item-text small">
                                    {{ auth()->user()->Nama_user }}<br>
                                    <span class="text-muted">{{ ucfirst(auth()->user()->role) }}</span>
                                </span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                                        @csrf
                                        <button class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('login') }}">Login</a></li>
                                <li><a class="dropdown-item" href="{{ route('register') }}">Daftar</a></li>
                            @endauth
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>