<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Shree Hari Supplier | Quality Products & Trusted Supplier')</title>
   <meta name="description"
    content="@yield('meta_description', 'Shree Hari Supplier offers quality products with reliable service. Explore our products and contact us for enquiries.')">
    <link rel="canonical" href="{{ url()->current() }}">

    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Archivo:wght@700;800&family=Source+Sans+3:wght@400;600&display=swap"
        rel="stylesheet">
    <link href="{{ asset('css/brick.css') }}" rel="stylesheet">
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
    <link href="{{ asset('css/about.css') }}" rel="stylesheet">
    <link href="{{ asset('css/contact.css') }}" rel="stylesheet">
    <link href="{{ asset('css/products.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

        @media (max-width: 991.98px) {
            .navbar-brick {
                min-height: 68px;
            }

            .navbar-brick .site-logo {
                height: 40px;
            }

            .navbar-brick .navbar-collapse {
                padding-top: 0.75rem;
                padding-bottom: 0.5rem;
            }
        }

        .scroll-top-btn {
            position: fixed;
            right: 1.25rem;
            bottom: 1.25rem;
            width: 46px;
            height: 46px;
            border: 0;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #b23a24;
            color: #fff;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.22);
            z-index: 1020;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(10px);
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease, background-color 0.2s ease;
        }

        .scroll-top-btn:hover {
            background-color: #8f2c1a;
            color: #fff;
        }

        .scroll-top-btn.is-visible {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateY(0);
        }

        .scroll-top-btn svg {
            width: 22px;
            height: 22px;
            display: block;
        }
    </style>
</head>

<body>
    <!-- Added sticky-top (use fixed-top if you want it overlaying a hero image) -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-brick sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/shree_hari_supplier_header_logo.png') }}" alt="Shree Hari Supplier"
                    class="site-logo">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"
                aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div id="nav" class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                            href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products') ? 'active' : '' }}"
                            href="{{ route('products') }}">Bricks</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                            href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer>
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <div>&copy; {{ date('Y') }} Shree Hari Supplier. All rights reserved.</div>
            <div>
                <a style="color: #fff !important; text-decoration: none !important;"
                    href="{{ route('driver.login') }}">Driver Login</a> &middot;
                <a style="color: #fff !important; text-decoration: none !important;"
                    href="{{ route('admin.login') }}">Admin Login</a>
            </div>
        </div>
    </footer>

    <button type="button" id="scrollTopBtn" class="scroll-top-btn" aria-label="Scroll to top" title="Back to top">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"
            aria-hidden="true">
            <rect x="2.5" y="6.5" width="19" height="5" rx="1" />
            <rect x="2.5" y="13.5" width="9" height="5" rx="1" />
            <rect x="13.5" y="13.5" width="8" height="5" rx="1" />
        </svg>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            const scrollTopBtn = document.getElementById('scrollTopBtn');
            if (!scrollTopBtn) return;

            const toggleVisibility = () => {
                if (window.scrollY > 300) {
                    scrollTopBtn.classList.add('is-visible');
                } else {
                    scrollTopBtn.classList.remove('is-visible');
                }
            };

            window.addEventListener('scroll', toggleVisibility, {
                passive: true
            });
            toggleVisibility();

            scrollTopBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        })();
    </script>
</body>

</html>
