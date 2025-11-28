<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* ======== THEME LAVENDER SOFT ======== */

        :root {
            --lavender-light: #EDE7F6;   /* background */
            --lavender-main:  #B39DDB;   /* navbar / primary */
            --lavender-dark:  #7E57C2;   /* hover / emphasis */
            --lavender-text:  #4A3F78;
        }

        body {
            background: var(--lavender-light);
            color: var(--lavender-text);
            font-family: "Segoe UI", sans-serif;
        }

        /* NAVBAR */
        .navbar-custom {
            background-color: var(--lavender-main) !important;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
        .navbar-custom .nav-link,
        .navbar-custom .navbar-brand {
            color: white !important;
            font-weight: 500;
        }
        .navbar-custom .nav-link:hover {
            color: var(--lavender-dark) !important;
            background: rgba(255,255,255,0.18);
            border-radius: 6px;
        }

        /* BUTTONS */
        .btn-primary {
            background-color: var(--lavender-dark);
            border-color: var(--lavender-dark);
        }
        .btn-primary:hover {
            background-color: #6a46a8;
            border-color: #6a46a8;
        }

        .btn-outline-light:hover {
            background: white;
            color: var(--lavender-dark) !important;
        }

        /* CARDS */
        .card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        /* TABLE */
        table thead {
            background: var(--lavender-main);
            color: white;
        }
        table tbody tr:hover {
            background: rgba(179,157,219,0.15);
        }

        /* ALERT */
        .alert {
            border-radius: 8px;
        }

        /* FOOTER(optional)
        footer {
            text-align:center;
            padding:20px;
            color:#6a46a8;
        } */
    </style>
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-custom mb-3">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard.index') }}">Sistem Inventori</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.index') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('stock.index') }}">Stok</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('reports.index') }}">Laporan</a></li>
                @endauth
            </ul>

            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item d-flex align-items-center me-3 text-white">
                        {{ Auth::user()->name }} ({{ Auth::user()->role }})
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-light">Keluar</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link text-white" href="{{ url('/login') }}">Masuk</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    @include('partials.alerts')
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@stack('scripts')
</body>
</html>
