@extends('layouts.app-bootstrap')

{{-- ======================================
        PATIENT SIDEBAR
====================================== --}}
@section('sidebar')
    <h4 class="text-center fw-bold mb-4 text-uppercase small">Patient Panel</h4>

    <a href="{{ route('patient.dashboard') }}"
       class="{{ request()->routeIs('patient.dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-house me-2"></i> Dashboard
    </a>

    <a href="{{ route('patient.appointments.index') }}"
       class="{{ request()->routeIs('patient.appointments.index') ? 'active' : '' }}">
        <i class="fa-solid fa-calendar-check me-2"></i> My Appointments
    </a>

    <a href="{{ route('patient.appointments.create') }}"
       class="{{ request()->routeIs('patient.appointments.create') ? 'active' : '' }}">
        <i class="fa-solid fa-calendar-plus me-2"></i> Book Appointment
    </a>

    <a href="{{ route('profile.edit') }}"
       class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">
        <i class="fa-solid fa-user me-2"></i> Profile
    </a>
@endsection



{{-- ======================================
        TOP NAVBAR  (Title Only!)
====================================== --}}
@section('navbar')
    <h4 class="fw-bold mb-0 text-primary">Patient Dashboard</h4>
@endsection



{{-- ======================================
        MAIN CONTENT
====================================== --}}
@section('content')

<style>
    .stat-card {
        border-radius: 10px;
        padding: 20px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        text-align: center;
        transition: .2s ease;
    }
    .stat-card:hover { background: #f8fafc; }

    .stat-card .icon {
        font-size: 32px;
        margin-bottom: 8px;
        opacity: .8;
    }

    .upcoming-box {
        border-left: 4px solid #2563eb;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
</style>


<!-- =======================
     STATS SECTION
======================= -->
<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="stat-card">
            <i class="fa-solid fa-list-check text-primary icon"></i>
            <div class="text-muted small">Total Appointments</div>
            <div class="h3 fw-bold">{{ $total }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <i class="fa-solid fa-hourglass-half text-warning icon"></i>
            <div class="text-muted small">Pending</div>
            <div class="h3 fw-bold">{{ $pending }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <i class="fa-solid fa-check-circle text-success icon"></i>
            <div class="text-muted small">Approved</div>
            <div class="h3 fw-bold">{{ $approved }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <i class="fa-solid fa-ban text-danger icon"></i>
            <div class="text-muted small">Cancelled</div>
            <div class="h3 fw-bold">{{ $cancelled }}</div>
        </div>
    </div>

</div>



<!-- =======================
     UPCOMING APPOINTMENT
======================= -->
@if ($upcoming)
<div class="upcoming-box p-4 mb-4">

    <div class="d-flex align-items-center mb-3">
        <i class="fa-solid fa-calendar-day text-primary fs-3 me-2"></i>
        <h5 class="fw-bold mb-0 text-primary">Upcoming Appointment</h5>
    </div>

    <div class="row mt-3">

        <div class="col-md-4 mb-2">
            <p class="text-muted small mb-1">Date</p>
            <p class="fw-bold fs-5">{{ $upcoming->appointment_date }}</p>
        </div>

        <div class="col-md-4 mb-2">
            <p class="text-muted small mb-1">Time</p>
            <p class="fw-bold fs-5">{{ $upcoming->appointment_time }}</p>
        </div>

        <div class="col-md-4 mb-2">
            <p class="text-muted small mb-1">Doctor</p>
            <p class="fw-bold fs-5">Dr. {{ $upcoming->doctor->user->name }}</p>
        </div>

    </div>
</div>
@endif

@endsection
