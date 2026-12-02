<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rangga Wayang Cup')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #eef3ef;
            background-image:
                linear-gradient(to right, rgba(27, 94, 47, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(27, 94, 47, 0.04) 1px, transparent 1px);
            background-size: 48px 48px;
            min-height: 100vh;
            color: #1f2937;
        }
        .nav-tarkam {
            background: #1b5e2f;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .14);
        }
        .nav-tarkam .navbar-brand {
            font-weight: 600;
            letter-spacing: .2px;
        }
        .nav-tarkam .nav-link {
            color: rgba(255, 255, 255, .88);
            padding: .9rem 1rem;
            border-bottom: 3px solid transparent;
            transition: border-color .15s ease, color .15s ease;
        }
        .nav-tarkam .nav-link:hover {
            color: #fff;
            border-bottom-color: rgba(255, 255, 255, .5);
        }
        .nav-tarkam .nav-link.aktif {
            color: #fff;
            border-bottom-color: #fff;
            font-weight: 600;
        }
        .kartu {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, .08);
            background: #fff;
        }
        .profil-dropdown {
            min-width: 240px;
            border-radius: 12px;
            border: 0;
            box-shadow: 0 10px 28px rgba(0, 0, 0, .16);
        }
        .badge-sanksi-kuning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }
        .badge-sanksi-merah {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $user = auth()->user();
        $isOperator = $user && $user->role === 'operator';
        $isManager = $user && $user->role === 'manager';
    @endphp

    <nav class="navbar navbar-expand-md navbar-dark nav-tarkam py-0 mb-4">
        <div class="container">
            <a class="navbar-brand py-2" href="{{ $isOperator ? route('jadwal') : route('beranda') }}">
                Rangga Wayang Cup
            </a>

            <button class="navbar-toggler my-2" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="menuUtama">
                <ul class="navbar-nav align-items-md-center">
                    @if ($isOperator)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('role.*') ? 'aktif' : '' }}"
                               href="{{ route('role.index') }}">Role</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('jadwal*') ? 'aktif' : '' }}"
                               href="{{ route('jadwal') }}">Jadwal Pertandingan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bagan*') ? 'aktif' : '' }}"
                               href="{{ route('bagan') }}">Bagan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('tim.*') ? 'aktif' : '' }}"
                               href="{{ route('tim.index') }}">Daftar Tim</a>
                        </li>
                    @elseif ($isManager)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('beranda') ? 'aktif' : '' }}"
                               href="{{ route('beranda') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('tim-saya.*') ? 'aktif' : '' }}"
                               href="{{ route('tim-saya.index') }}">Tim Saya</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bagan*') ? 'aktif' : '' }}"
                               href="{{ route('bagan') }}">Bagan</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('beranda') ? 'aktif' : '' }}"
                               href="{{ route('beranda') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('jadwal*') ? 'aktif' : '' }}"
                               href="{{ route('jadwal') }}">Jadwal Pertandingan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bagan*') ? 'aktif' : '' }}"
                               href="{{ route('bagan') }}">Bagan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('tim.*') ? 'aktif' : '' }}"
                               href="{{ route('tim.index') }}">Daftar Tim</a>
                        </li>
                    @endif

                    {{-- Menu Profil --}}
                    <li class="nav-item dropdown ms-md-3">
                        <a class="nav-link py-2 d-flex align-items-center" href="#" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Profil">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                            </svg>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end profil-dropdown p-3">
                            @auth
                                <div class="d-flex align-items-center gap-2 pb-2 mb-2 border-bottom">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#1b5e2f" viewBox="0 0 16 16">
                                        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                                        <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                                    </svg>
                                    <span class="fw-bold">Profil</span>
                                </div>
                                <div class="small mb-1">
                                    <span class="text-muted">Nama User :</span>
                                    <span class="fw-semibold">{{ $user->Nama_user }}</span>
                                </div>
                                <div class="small mb-3">
                                    @if ($isManager)
                                        <span class="text-muted">Manajemen Tim :</span>
                                        <span class="fw-semibold">{{ $user->tim->Nama_tim ?? 'Belum ditetapkan' }}</span>
                                    @else
                                        <span class="text-muted">Role :</span>
                                        <span class="fw-semibold">{{ ucfirst($user->role) }}</span>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-danger w-100 fw-semibold">Logout</button>
                                </form>
                            @else
                                <div class="fw-bold pb-2 mb-2 border-bottom">Akun</div>
                                <a class="btn btn-success w-100 mb-2" href="{{ route('login') }}">Login</a>
                                <a class="btn btn-outline-success w-100" href="{{ route('register') }}">Buat Akun Manajemen</a>
                            @endauth
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>