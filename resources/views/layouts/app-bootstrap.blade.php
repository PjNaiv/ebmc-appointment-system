<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <!-- MOBILE RESPONSIVE + iOS SAFE AREA -->
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EBMC Appointment System') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* -------------------------------
           GLOBAL
        ------------------------------- */
        body {
            background: linear-gradient(135deg, #f4f7fc, #e8effc);
            min-height: 100vh;
            padding-top: env(safe-area-inset-top);
            padding-bottom: env(safe-area-inset-bottom);
            font-family: "Inter", sans-serif;
            margin: 0 !important;
            transition: 0.25s ease-in-out;
        }

        /* -------------------------------
           SIDEBAR (Desktop)
        ------------------------------- */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #1e3a8a;
            color: #e2e8f0;
            padding: 1.4rem 0;
            position: fixed;
            top: 0;
            left: 0;
            transition: 0.3s ease-in-out;
            z-index: 9999;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }

        .sidebar a {
            color: #dbeafe;
            padding: 12px 22px;
            display: block;
            margin: 6px 12px;
            border-radius: 8px;
            text-decoration: none;
            transition: .25s;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #2563eb;
            color: #fff;
            transform: translateX(5px);
        }

        /* --------------------------------
           MOBILE SIDEBAR (Hidden by default)
        --------------------------------*/
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-260px);
            }
            .sidebar.active {
                transform: translateX(0);
            }
        }

        /* -------------------------------
           CONTENT AREA
        ------------------------------- */
        .content-area {
            padding: 24px;
            transition: 0.25s ease-in-out;
        }

        .has-sidebar .content-area {
            margin-left: 260px;
        }

        @media (max-width: 992px) {
            .has-sidebar .content-area {
                margin-left: 0 !important;
            }
        }

        /* -------------------------------
           TOP NAVBAR
        ------------------------------- */
        .top-navbar {
            background: #ffffffcc;
            backdrop-filter: blur(6px);
            border-radius: 12px;
            padding: 16px 22px;
            margin-bottom: 18px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.06);
        }

        /* -------------------------------
           TABLE MOBILE SCROLL
        ------------------------------- */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* -------------------------------
           MOBILE FORM IMPROVEMENTS
        ------------------------------- */
        @media (max-width: 768px) {
            input, select, textarea {
                width: 100% !important;
                font-size: 1rem !important;
            }
            button, a.btn {
                padding: 12px 16px !important;
                font-size: 1rem !important;
            }
        }

        /* -------------------------------
           DARK MODE
        ------------------------------- */
        body.dark-mode {
            background: #0d1117 !important;
            color: #e6edf3 !important;
        }

        body.dark-mode .sidebar {
            background: #161b22 !important;
        }

        body.dark-mode .sidebar a {
            color: #c9d1d9 !important;
        }

        body.dark-mode .sidebar a.active,
        body.dark-mode .sidebar a:hover {
            background: #30363d !important;
        }

        body.dark-mode .top-navbar {
            background: #161b22dd !important;
            border: 1px solid #30363d;
        }

        body.dark-mode .content-area,
        body.dark-mode main,
        body.dark-mode .card,
        body.dark-mode .table,
        body.dark-mode input,
        body.dark-mode select,
        body.dark-mode textarea {
            background: #161b22 !important;
            color: #c9d1d9 !important;
            border-color: #30363d !important;
        }

        body.dark-mode .btn-primary {
            background: #238636 !important;
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="d-flex {{ auth()->check() && View::hasSection('sidebar') ? 'has-sidebar' : '' }}">

    {{-- SIDEBAR --}}
    @if(auth()->check() && View::hasSection('sidebar'))
        <div class="sidebar" id="sidebar">@yield('sidebar')</div>
    @endif

    {{-- PAGE CONTENT --}}
    <div class="content-area flex-grow-1">

        {{-- NAVBAR --}}
        @if(auth()->check() && View::hasSection('navbar'))
            <div class="top-navbar d-flex justify-content-between align-items-center">

                {{-- MOBILE BURGER BUTTON --}}
                <button id="sidebarToggle" class="btn btn-outline-primary d-lg-none me-3">
                    <i class="fa-solid fa-bars"></i>
                </button>

                {{-- PAGE TITLE --}}
                <div>@yield('navbar')</div>

                {{-- RIGHT ACTIONS --}}
                <div class="d-flex align-items-center">

                    {{-- DARK MODE --}}
                    <button id="darkModeToggle" class="btn btn-sm btn-outline-secondary rounded-circle me-3">
                        <i id="darkModeIcon" class="fa-solid fa-moon"></i>
                    </button>

                    {{-- USER DROPDOWN --}}
                    <div class="dropdown">
                        <a class="dropdown-toggle d-flex align-items-center text-decoration-none"
                           data-bs-toggle="dropdown">
                            <span class="fw-semibold me-2">{{ auth()->user()->name }}</span>
                            <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
                                 width="42" class="rounded-circle border shadow-sm">
                        </a>

                        <ul class="dropdown-menu shadow dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fa-solid fa-user me-2"></i> Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item text-danger"
                                   onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                </a>
                            </li>
                        </ul>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST">@csrf</form>
                    </div>

                </div>
            </div>
        @endif

        {{-- MAIN CONTENT --}}
        <main>@yield('content')</main>

    </div>
</div>


{{-- TOAST MESSAGES --}}
<script>
    @if (session('success'))
    Swal.fire({
        toast:true, position:'top-end', icon:'success',
        title:"{{ session('success') }}",
        showConfirmButton:false, timer:2600, timerProgressBar:true
    });
    @endif

    @if (session('error'))
    Swal.fire({
        toast:true, position:'top-end', icon:'error',
        title:"{{ session('error') }}",
        showConfirmButton:false, timer:2600, timerProgressBar:true
    });
    @endif
</script>


{{-- DARK MODE --}}
<script>
    function refreshIcon() {
        document.getElementById("darkModeIcon").className =
            document.body.classList.contains("dark-mode")
                ? "fa-solid fa-sun"
                : "fa-solid fa-moon";
    }

    if (localStorage.getItem("darkMode") === "enabled") {
        document.body.classList.add("dark-mode");
    }
    refreshIcon();

    document.getElementById("darkModeToggle").addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");
        localStorage.setItem("darkMode",
            document.body.classList.contains("dark-mode") ? "enabled" : "disabled"
        );
        refreshIcon();
    });
</script>


{{-- MOBILE SIDEBAR TOGGLE --}}
<script>
    const sidebarToggle = document.getElementById("sidebarToggle");
    const sidebar = document.getElementById("sidebar");

    if (sidebarToggle) {
        sidebarToggle.addEventListener("click", () => {
            sidebar.classList.toggle("active");
        });
    }
</script>


@stack('scripts')
</body>
</html>
