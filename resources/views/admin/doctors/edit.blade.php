@extends('layouts.app-bootstrap')

{{-- =========================================
        ADMIN SIDEBAR
========================================= --}}
@section('sidebar')
    <h4 class="text-center fw-bold mb-4 text-uppercase small">Admin Panel</h4>

    <a href="{{ route('admin.dashboard') }}">
        <i class="fa-solid fa-chart-line me-2"></i> Dashboard
    </a>

    <a href="{{ route('admin.appointments.index') }}">
        <i class="fa-solid fa-calendar-check me-2"></i> Appointments
    </a>

    <a href="{{ route('admin.doctors.index') }}" class="active">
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
    <div>
        <h4 class="fw-bold mb-0 text-primary">Edit Doctor</h4>
        <div class="text-muted small">Modify account & professional information</div>
    </div>

    <a href="{{ route('admin.doctors.index') }}" class="btn btn-secondary shadow-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to List
    </a>
</div>
@endsection



{{-- =========================================
        MAIN CONTENT
========================================= --}}
@section('content')

<style>
    .form-section-title {
        font-weight: 700;
        font-size: 1.1rem;
        color: #1e3a8a;
        margin-bottom: 12px;
    }
    .form-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        padding: 25px;
    }
    .info-box {
        border-left: 4px solid #dc2626;
        background: #fff5f5;
        padding: 12px 16px;
        border-radius: 6px;
    }
</style>


{{-- WARNING IF NO SCHEDULE --}}
@if(!$doctor->schedule)
    <div class="info-box mb-4 shadow-sm">
        <i class="fa-solid fa-triangle-exclamation text-danger me-2"></i>
        <strong>This doctor has no schedule.</strong>
        Patients cannot book appointments until a schedule is assigned.
        <a href="{{ route('admin.doctors.schedule', $doctor->id) }}" class="fw-semibold text-primary">
            Click here to set schedule.
        </a>
    </div>
@endif



<div class="form-card">

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <strong>Please fix the following errors:</strong>
            <ul class="mt-2 mb-1">
                @foreach ($errors->all() as $error)
                    <li class="small">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form method="POST" action="{{ route('admin.doctors.update', $doctor) }}">
        @csrf
        @method('PUT')


        {{-- ========================
            ACCOUNT INFORMATION
        ========================= --}}
        <div class="form-section-title">
            <i class="fa-solid fa-user-shield me-2"></i> Account Information
        </div>

        <div class="row g-3 mb-4">

            {{-- Full Name --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">Full Name</label>
                <input type="text" name="name"
                       value="{{ old('name', $doctor->user->name) }}"
                       class="form-control shadow-sm" required>
            </div>

            {{-- Email --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email" name="email"
                       value="{{ old('email', $doctor->user->email) }}"
                       class="form-control shadow-sm" required>
            </div>

            {{-- Phone Number --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">Phone Number</label>
                <input type="text" name="phone_number"
                       value="{{ old('phone_number', $doctor->user->phone_number) }}"
                       class="form-control shadow-sm">
            </div>

            {{-- New Password --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">New Password (Optional)</label>
                <input type="password" name="password"
                       class="form-control shadow-sm">
            </div>

            {{-- Confirm New Password --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">Confirm New Password</label>
                <input type="password" name="password_confirmation"
                       class="form-control shadow-sm">
            </div>

        </div>


        {{-- ========================
            PROFESSIONAL INFORMATION
        ========================= --}}
        <div class="form-section-title">
            <i class="fa-solid fa-stethoscope me-2"></i> Professional Information
        </div>

        <div class="row g-3 mb-4">

            {{-- Department --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">Department</label>
                <select name="department_id" class="form-select shadow-sm">
                    <option value="">-- Select Department --</option>

                    @foreach($departments as $department)
                        <option value="{{ $department->id }}"
                            @selected($doctor->department_id == $department->id)>
                            {{ $department->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- Specialization --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">Specialization</label>
                <input type="text" name="specialization"
                       value="{{ old('specialization', $doctor->specialization) }}"
                       class="form-control shadow-sm">
            </div>

        </div>


        {{-- ========================
            SCHEDULE SHORTCUT
        ========================= --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">Schedule</label>

            <div class="d-flex align-items-center flex-wrap gap-2">

                @if($doctor->schedule)
                    <span class="badge bg-success px-3 py-2">
                        {{ strtoupper($doctor->schedule->days) }}
                        |
                        {{ $doctor->schedule->start_time }}–{{ $doctor->schedule->end_time }}
                    </span>
                @else
                    <span class="badge bg-danger px-3 py-2">No Schedule Set</span>
                @endif

                <a href="{{ route('admin.doctors.schedule', $doctor->id) }}"
                   class="btn btn-outline-primary btn-sm shadow-sm">
                    <i class="fa-solid fa-calendar-week me-1"></i> Manage Schedule
                </a>

            </div>
        </div>


        {{-- SAVE BUTTON --}}
        <div class="d-flex justify-content-end mt-4">
            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                <i class="fa-solid fa-check me-1"></i> Save Changes
            </button>
        </div>

    </form>

</div>

@endsection
