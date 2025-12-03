<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">

        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('landing') }}">
            <img src="/images/logo.png" class="me-2" style="height:32px;">
            <div class="d-flex flex-column lh-1">
                <span class="fw-bold">EBMC Virac</span>
                <small class="text-white-50">Appointment System</small>
            </div>
        </a>

        <!-- Mobile toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation -->
        <div class="collapse navbar-collapse" id="mainNavbar">

            <!-- LEFT MENU -->
            <ul class="navbar-nav me-auto ms-lg-4">

                @auth

                    {{-- ADMIN LINKS --}}
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                               href="{{ route('admin.dashboard') }}">
                                <i class="fa-solid fa-chart-line me-1"></i> Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}"
                               href="{{ route('admin.departments.index') }}">
                                <i class="fa-solid fa-building me-1"></i> Departments
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}"
                               href="{{ route('admin.doctors.index') }}">
                                <i class="fa-solid fa-user-doctor me-1"></i> Doctors
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}"
                               href="{{ route('admin.appointments.index') }}">
                                <i class="fa-solid fa-calendar-check me-1"></i> Appointments
                            </a>
                        </li>
                    @endif

                    {{-- DOCTOR LINKS --}}
                    @if(auth()->user()->role === 'doctor')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}"
                               href="{{ route('doctor.dashboard') }}">
                                <i class="fa-solid fa-chart-line me-1"></i> Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('doctor.appointments.*') ? 'active' : '' }}"
                               href="{{ route('doctor.appointments.index') }}">
                                <i class="fa-solid fa-calendar-days me-1"></i> My Appointments
                            </a>
                        </li>
                    @endif

                    {{-- PATIENT LINKS --}}
                    @if(auth()->user()->role === 'patient')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('patient.appointments.index') ? 'active' : '' }}"
                               href="{{ route('patient.appointments.index') }}">
                                <i class="fa-solid fa-calendar-day me-1"></i> My Appointments
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('patient.appointments.create') ? 'active' : '' }}"
                               href="{{ route('patient.appointments.create') }}">
                                <i class="fa-solid fa-calendar-plus me-1"></i> Book Appointment
                            </a>
                        </li>
                    @endif

                @endauth
            </ul>

            <!-- RIGHT MENU -->
            <ul class="navbar-nav ms-auto">

                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                            <div class="me-2 text-end">
                                <div class="fw-semibold">{{ Auth::user()->name }}</div>
                                <small class="text-white-50 text-capitalize">{{ Auth::user()->role }}</small>
                            </div>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fa-solid fa-user me-2"></i> Profile
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i> Log Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth

            </ul>

        </div>
    </div>
</nav>
