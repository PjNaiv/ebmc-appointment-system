@extends('layouts.app-bootstrap')

{{-- =========================================
        SIDEBAR
========================================= --}}
@section('sidebar')
    <h4 class="text-center fw-bold mb-4 text-uppercase small">Admin Panel</h4>

    <a href="{{ route('admin.dashboard') }}" class="active">
        <i class="fa-solid fa-chart-line me-2"></i> Dashboard
    </a>

    <a href="{{ route('admin.appointments.index') }}">
        <i class="fa-solid fa-calendar-check me-2"></i> Appointments
    </a>

    <a href="{{ route('admin.doctors.index') }}">
        <i class="fa-solid fa-user-doctor me-2"></i> Doctors
    </a>

    <a href="{{ route('admin.patients.index') }}">
        <i class="fa-solid fa-hospital-user me-2"></i> Patients
    </a>

    <a href="{{ route('admin.departments.index') }}">
        <i class="fa-solid fa-building me-2"></i> Departments
    </a>
@endsection



{{-- =========================================
        NAVBAR
========================================= --}}
@section('navbar')
<div class="d-flex justify-content-between align-items-center">
    <h4 class="fw-bold mb-0 text-primary">Dashboard</h4>

    <div class="d-flex align-items-center gap-2">
        <span class="fw-semibold">{{ auth()->user()->name }}</span>
        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
             width="40" class="rounded-circle border shadow-sm">
    </div>
</div>
@endsection



{{-- =========================================
        MAIN CONTENT
========================================= --}}
@section('content')

<style>
    .dashboard-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 25px;
    }
</style>

<div class="dashboard-card">
    <h5 class="fw-bold text-primary mb-3">
        <i class="fa-solid fa-circle-check me-2"></i>
        You’re logged in!
    </h5>

    <p class="text-muted mb-0">
        Use the sidebar to manage hospital operations.
    </p>
</div>

@endsection
