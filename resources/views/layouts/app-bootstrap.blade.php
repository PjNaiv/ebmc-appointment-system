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
        body {
            background: linear-gradient(135deg, #f4f7fc, #e8effc);
            min-height: 100vh;
            padding-top: env(safe-area-inset-top);
            padding-bottom: env(safe-area-inset-bottom);
            font-family: "Inter", sans-serif;
            margin: 0 !important;
            transition: 0.25s ease-in-out;
        }

        /* SIDEBAR */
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
            z-index: 1051; /* above backdrop */
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .sidebar a {
            color: #dbeafe;
            padding: 12px 22px;
            display: block;
            margin: 6px 12px;
            border-radius: 8px;
            text-decoration: none;
            transition: .25s;
            word-break: break-word;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #2563eb;
            color: #fff;
            transform: translateX(5px);
        }

        /* SIDEBAR BACKDROP (MOBILE) */
        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.40);
            backdrop-filter: blur(1px);
            z-index: 1050;
            display: none;
        }
        .sidebar-backdrop.active {
            display: block;
        }

        /* MOBILE SIDEBAR SLIDE */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-260px); }
            .sidebar.active { transform: translateX(0); }
        }

        /* CONTENT AREA */
        .content-area {
            padding: 24px;
            transition: 0.25s ease-in-out;
            width: 100%;
            max-width: 100%;
        }
        .has-sidebar .content-area { margin-left: 260px; }

        @media (max-width: 992px) {
            .has-sidebar .content-area {
                margin-left: 0 !important;
                padding: 16px;
            }
        }

        /* NAVBAR */
        .top-navbar {
            background: #ffffffcc;
            backdrop-filter: blur(6px);
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 18px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.06);
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Make navbar content wrap nicely on phones */
        .navbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1 1 auto;
            min-width: 0;
        }
        .navbar-title {
            min-width: 0;
        }
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 0 0 auto;
        }

        /* Notification dropdown width on mobile */
        @media (max-width: 576px) {
            .notification-dropdown {
                width: min(92vw, 320px) !important;
            }
        }

        /* Dark mode */
        body.dark-mode { background: #0d1117 !important; color: #e6edf3 !important; }
        body.dark-mode .sidebar { background: #161b22 !important; }
        body.dark-mode .sidebar a { color: #c9d1d9 !important; }
        body.dark-mode .sidebar a.active,
        body.dark-mode .sidebar a:hover { background: #30363d !important; }
        body.dark-mode .top-navbar { background: #161b22dd !important; border: 1px solid #30363d; }
        body.dark-mode .content-area,
        body.dark-mode .card,
        body.dark-mode input,
        body.dark-mode select,
        body.dark-mode textarea { background: #161b22 !important; color: #c9d1d9 !important; }

        .notification-dropdown { max-height: 320px; overflow-y: auto; }

        /* Small phone tweaks */
        @media (max-width: 576px) {
            .top-navbar {
                padding: 12px 12px;
                border-radius: 10px;
            }
            .avatar-img {
                width: 34px !important;
                height: 34px !important;
            }
            .user-name {
                display: none; /* hide name on very small screens */
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="d-flex {{ auth()->check() && View::hasSection('sidebar') ? 'has-sidebar' : '' }}">

    {{-- MOBILE BACKDROP --}}
    @if(auth()->check() && View::hasSection('sidebar'))
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    @endif

    {{-- SIDEBAR --}}
    @if(auth()->check() && View::hasSection('sidebar'))
        <div class="sidebar" id="sidebar">@yield('sidebar')</div>
    @endif

    {{-- PAGE CONTENT --}}
    <div class="content-area flex-grow-1">

        {{-- NAVBAR --}}
        @if(auth()->check() && View::hasSection('navbar'))
            <div class="top-navbar d-flex justify-content-between align-items-center">

                <div class="navbar-left">
                    {{-- MOBILE MENU --}}
                    <button id="sidebarToggle" class="btn btn-outline-primary d-lg-none">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                    {{-- PAGE TITLE --}}
                    <div class="navbar-title">@yield('navbar')</div>
                </div>

                {{-- RIGHT HEADER ACTIONS --}}
                <div class="navbar-right">

                    {{-- 🔔 NOTIFICATION BELL --}}
                    <div class="dropdown">
                        <button type="button" class="btn btn-light position-relative" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-bell"></i>

                            @php $unread = auth()->user()->unreadNotifications()->count(); @endphp

                            @if($unread > 0)
                                <span class="badge bg-danger rounded-circle position-absolute top-0 start-100 translate-middle">
                                    {{ $unread }}
                                </span>
                            @endif
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow p-2 notification-dropdown" style="width:260px;">
                            <h6 class="dropdown-header">Notifications</h6>

                            @forelse(auth()->user()->notifications()->take(10)->get() as $n)
                                <li class="mb-2">
                                    <div class="p-2 rounded {{ $n->read_at ? 'bg-light' : 'bg-primary bg-opacity-10' }}">
                                        <small>{{ $n->data['message'] }}</small>
                                    </div>
                                </li>
                            @empty
                                <li><span class="text-muted small px-2">No notifications</span></li>
                            @endforelse

                            <li><hr></li>

                            <li class="text-center">
                                <form action="{{ route('notifications.markAll') }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-primary w-100">
                                        Mark all as read
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>

                    {{-- DARK MODE BUTTON --}}
                    <button id="darkModeToggle" class="btn btn-sm btn-outline-secondary rounded-circle">
                        <i id="darkModeIcon" class="fa-solid fa-moon"></i>
                    </button>

                    {{-- USER MENU --}}
                    <div class="dropdown">
                        <a class="dropdown-toggle d-flex align-items-center text-decoration-none"
                           data-bs-toggle="dropdown" href="#" role="button">
                            <span class="fw-semibold me-2 user-name">{{ auth()->user()->name }}</span>
                            <img
                                src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
                                width="42"
                                height="42"
                                class="rounded-circle border shadow-sm avatar-img"
                                alt="User Avatar"
                            >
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

{{-- TOAST ALERTS --}}
<script>
@if (session('success'))
Swal.fire({ toast:true, position:'top-end', icon:'success',
    title:"{{ session('success') }}", timer:2600, showConfirmButton:false });
@endif

@if (session('error'))
Swal.fire({ toast:true, position:'top-end', icon:'error',
    title:"{{ session('error') }}", timer:2600, showConfirmButton:false });
@endif
</script>

{{-- DARK MODE --}}
<script>
function refreshIcon() {
    const icon = document.getElementById("darkModeIcon");
    if (!icon) return;

    icon.className =
        document.body.classList.contains("dark-mode") ? "fa-solid fa-sun" : "fa-solid fa-moon";
}

if (localStorage.getItem("darkMode") === "enabled") {
    document.body.classList.add("dark-mode");
}
refreshIcon();

const darkBtn = document.getElementById("darkModeToggle");
if (darkBtn) {
    darkBtn.addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");
        localStorage.setItem("darkMode",
            document.body.classList.contains("dark-mode") ? "enabled" : "disabled"
        );
        refreshIcon();
    });
}
</script>

{{-- MOBILE SIDEBAR (with backdrop + click-to-close + link auto-close) --}}
<script>
const sidebarToggle = document.getElementById("sidebarToggle");
const sidebar = document.getElementById("sidebar");
const backdrop = document.getElementById("sidebarBackdrop");

function openSidebar() {
    if (!sidebar) return;
    sidebar.classList.add("active");
    if (backdrop) backdrop.classList.add("active");
    document.body.style.overflow = "hidden"; // prevent background scroll
}

function closeSidebar() {
    if (!sidebar) return;
    sidebar.classList.remove("active");
    if (backdrop) backdrop.classList.remove("active");
    document.body.style.overflow = ""; // restore scroll
}

if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener("click", () => {
        if (sidebar.classList.contains("active")) closeSidebar();
        else openSidebar();
    });
}

if (backdrop) {
    backdrop.addEventListener("click", closeSidebar);
}

// Auto-close when a sidebar link is tapped (mobile UX)
if (sidebar) {
    sidebar.addEventListener("click", (e) => {
        const a = e.target.closest("a");
        if (!a) return;

        // Only close on mobile screens
        if (window.matchMedia("(max-width: 992px)").matches) {
            closeSidebar();
        }
    });
}

// Close on ESC
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") closeSidebar();
});
</script>

@stack('scripts')
</body>
</html>
