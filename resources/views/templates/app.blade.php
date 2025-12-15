<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Coney Island' }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=SF+Pro+Display:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'SF Pro Display', sans-serif !important;
            overflow-x: hidden;
        }

        /* BACKGROUND BLUR */
        .bg-blur {
            position: fixed;
            inset: 0;
            background-image: url('https://static.wixstatic.com/media/feddcd_44de6fad18254f26b92593748b61a496~mv2.jpg');
            background-size: cover;
            background-position: center;
            filter: blur(16px) brightness(0.55) saturate(1.2);
            transform: scale(1.08);
            z-index: -1;
        }

    
        .navbar {
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 2000;
            backdrop-filter: blur(40px) saturate(180%);
            -webkit-backdrop-filter: blur(40px) saturate(180%);
            background: rgba(14, 13, 13, 0.12) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow:
                0 0 25px rgba(0, 0, 0, 0.35),
                inset 0 0 20px rgba(255, 255, 255, 0.15);
            padding: 14px 0;
            opacity: 0;
            transform: translateY(-24px);
            transition: all 0.6s ease;
        }

        .navbar.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* NAVBAR SCROLL EFFECT */
        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.25) !important;
            border-bottom-color: rgba(255, 255, 255, 0.4);
            box-shadow:
                0 0 25px rgba(0, 0, 0, 0.4),
                inset 0 0 25px rgba(255, 255, 255, 0.18);
        }

        /* NAVBAR HIDDEN WHEN SCROLL DOWN */
        .navbar.hidden {
            transform: translateY(-100px);
            opacity: 0;
        }

        /* NAVBAR LINKS */
        .nav-link {
            color: #fff !important;
            font-weight: 600;
            font-size: 16px;
            margin-right: 18px;
            transition: 0.3s ease;
        }

        .nav-link:hover {
            color: #bcdfff !important;
            text-shadow: 0px 0px 12px rgba(255, 255, 255, 0.8);
        }

        /* BRAND TEXT */
        .navbar-brand {
            font-size: 20px;
            font-weight: 700;
            color: #fff !important;
            text-shadow: 0 0 12px rgba(255, 255, 255, 0.6);
        }

        /* MAIN CONTENT (AVOID OVERLAP NAVBAR) */
        .main-content {
            padding-top: 140px;
            padding-bottom: 40px;
        }

        /* logo navbar */
        .navbar-brand img {
            background: transparent;
            display: block;
            border: none !important;
            outline: none !important;
            mix-blend-mode: normal;
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg" id="navbar">
        <div class="container">

            {{-- Brand Logo --}}
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('logos-removebg-preview.png') }}" alt="Logo" height="40" class="me-2">
                Recreations Coney Island
            </a>

            {{-- Toggle --}}
            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Menu --}}
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">

                    @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'staff']))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('ticket.index') }}">Ticket</a>
                        </li>
                    @endif

                </ul>

                {{-- User Buttons --}}
                <ul class="navbar-nav ms-auto">
                    @guest
                        <li class="nav-item"><a href="{{ url('/login') }}" class="nav-link">Login</a></li>
                        <li class="nav-item"><a href="{{ url('/register') }}" class="nav-link">Sign Up</a></li>
                    @else
                        <li class="nav-item">
                            <span class="nav-link">Hi, {{ Auth::user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="btn btn-link nav-link" type="submit">Logout</button>
                            </form>
                        </li>
                    @endguest
                </ul>

            </div>
        </div>
    </nav>

    {{-- BACKGROUND --}}
    <div class="bg-blur"></div>

    {{-- CONTENT --}}
    <div class="container main-content">
        @yield('content')
    </div>

    {{-- SCRIPTS --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

    <script>
        const navbar = document.getElementById("navbar");
        let prevScrollPos = window.pageYOffset;

        window.addEventListener("load", () => {
            navbar.classList.add("visible");
        });

        window.addEventListener("scroll", () => {
            const currentScroll = window.pageYOffset;

            // Change navbar transparency when scrolled
            if (currentScroll > 60) {
                navbar.classList.add("scrolled");
            } else {
                navbar.classList.remove("scrolled");
            }

            // Hide when scrolling down
            if (prevScrollPos > currentScroll) {
                navbar.classList.remove("hidden");
            } else {
                navbar.classList.add("hidden");
            }

            prevScrollPos = currentScroll;
        });
    </script>

</body>
</html>
