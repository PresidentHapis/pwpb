<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolEvent - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --lav-50:    #faf8ff;
            --lav-100:   #ede8ff;
            --lav-200:   #d4c8f5;
            --lav-300:   #bbaee0;
            --lav-600:   #7c5cbf;
            --lav-700:   #6a4da8;
            --lav-800:   #3d2a72;
            --lav-text:  #6b549e;
            --lav-muted: #7c6aac;
        }

        body {
            background: linear-gradient(160deg, #f0ebff 0%, #faf8ff 50%, #f3eeff 100%);
            min-height: 100vh;
            font-family: sans-serif;
            display: flex;
            flex-direction: column;
        }

        .lav-navbar {
            background: #fff;
            border-bottom: 1px solid var(--lav-200);
            box-shadow: 0 2px 12px rgba(124, 92, 191, 0.08);
            padding: 0.75rem 0;
        }
        .lav-navbar .navbar-brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: var(--lav-800);
            text-decoration: none;
        }
        .lav-navbar .navbar-brand .brand-icon {
            width: 32px; height: 32px;
            border-radius: 10px;
            background: var(--lav-600);
            display: flex; align-items: center; justify-content: center;
        }
        .lav-navbar .navbar-brand .brand-icon i { font-size: 16px; color: #fff; }
        .lav-navbar .nav-link {
            font-size: 13.5px; font-weight: 500;
            color: var(--lav-muted);
            padding: 6px 14px; border-radius: 10px;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
            display: inline-flex; align-items: center; gap: 5px;
        }
        .lav-navbar .nav-link:hover,
        .lav-navbar .nav-link.active { background: var(--lav-100); color: var(--lav-800); }
        .lav-navbar .navbar-toggler {
            border: 1px solid var(--lav-200); border-radius: 8px; padding: 5px 9px;
        }
        .lav-navbar .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%237c5cbf' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* user badge */
        .user-badge {
            display: inline-flex; align-items: center; gap: 7px;
            background: var(--lav-100);
            border-radius: 20px;
            padding: 5px 14px 5px 8px;
            font-size: 13.5px; font-weight: 600;
            color: var(--lav-800);
        }
        .user-badge .avatar {
            width: 26px; height: 26px; border-radius: 50%;
            background: var(--lav-600);
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; color: #fff; font-weight: 700;
        }

        .btn-logout {
            font-size: 13px; font-weight: 600;
            color: #dc3545; border: 1.5px solid #dc3545;
            border-radius: 10px; padding: 5px 14px;
            background: transparent;
            transition: background .15s, color .15s;
            cursor: pointer;
        }
        .btn-logout:hover { background: #dc3545; color: #fff; }

        .lav-main { flex: 1; padding: 2.5rem 1rem; }

        .lav-footer {
            background: #fff;
            border-top: 1px solid var(--lav-200);
            padding: 1.25rem 0; text-align: center;
        }
        .lav-footer p {
            font-size: 12.5px; color: var(--lav-muted); margin: 0;
            display: inline-flex; align-items: center; gap: 6px;
        }
    </style>
</head>
<body>

<nav class="lav-navbar navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="/">
            <div class="brand-icon"><i class="bi bi-calendar-event"></i></div>
            SchoolEvent
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">
                        <i class="bi bi-house"></i> Home
                    </a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('dashboard*') ? 'active' : '' }}" href="/dashboard">
                        <i class="bi bi-grid-3x3-gap"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('katalog*') ? 'active' : '' }}" href="/katalog">
                        <i class="bi bi-item"></i> Detail Acara
                    </a>
                </li>
                @endauth
            </ul>

            {{-- Kanan navbar --}}
            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                @guest
                    {{-- Tamu: tampilkan Login & Register --}}
                    <a href="/login" class="nav-link">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                    <a href="/register"
                       class="btn btn-sm fw-semibold text-white"
                       style="background:var(--lav-600); border-radius:10px; padding:5px 16px;">
                        <i class="bi bi-person-plus"></i> Register
                    </a>
                @else
                    {{-- Auth: tampilkan nama & logout --}}
                    <div class="user-badge">
                        <div class="avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        Halo, {{ Auth::user()->name }}
                    </div>

                    <form action="/logout" method="POST" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </button>
                    </form>
                @endguest
            </div>
        </div>

    </div>
</nav>

<main class="lav-main">
    <div class="container">
        @yield('content')
    </div>
</main>

<footer class="lav-footer">
    <p>
        <i class="bi bi-c-circle" style="color: var(--lav-300)"></i>
        2026 SMK Plus Pelita Nusantara
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
