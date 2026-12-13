<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Shree Hari Supplier</title>
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Archivo:wght@700;800&family=Source+Sans+3:wght@400;600&display=swap"
        rel="stylesheet">
    <link href="{{ asset('css/brick.css') }}" rel="stylesheet">
    <style>
        .navbar-brick {
            min-height: 76px;
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
            z-index: 1030;
        }

        .navbar-brick .navbar-brand {
            display: inline-flex;
            align-items: center;
            padding: 0;
            margin-right: 1rem;
        }

        .navbar-brick .site-logo {
            display: block;
            height: 44px;
            width: auto;
            object-fit: contain;
        }
    </style>
    @stack('styles')
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-brick sticky-top">
        <div class="container">
            <a class="navbar-brand py-1 m-0" href="{{ route('home') }}">
                <img src="{{ asset('images/shree_hari_supplier_header_logo.png') }}" alt="Shree Hari Supplier"
                    class="site-logo">
            </a>

            <button class="navbar-toggler border-0 px-2" type="button" data-bs-toggle="collapse"
                data-bs-target="#panelNavbar" aria-controls="panelNavbar" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="panelNavbar">
                <ul class="navbar-nav ms-lg-auto align-items-lg-center gap-2 gap-lg-3 pt-3 pt-lg-0">
                    @if (auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link text-white py-1 text-nowrap"
                                href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white py-1 text-nowrap"
                                href="{{ route('admin.drivers') }}">Drivers</a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <span class="nav-link py-1 text-white-50 small text-nowrap">{{ auth()->user()->name }}</span>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light text-nowrap w-100 w-lg-auto">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
