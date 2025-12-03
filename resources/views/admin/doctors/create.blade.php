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
        <h4 class="fw-bold mb-0 text-primary">Add New Doctor</h4>
        <span class="text-muted small">Create account and professional details</span>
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
        border-left: 4px solid #2563eb;
        background: #eff6ff;
        padding: 12px 16px;
        border-radius: 6px;
    }
</style>


<div class="form-card mb-4">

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


    <form method="POST" action="{{ route('admin.doctors.store') }}">
        @csrf


        {{-- ========================
            ACCOUNT INFORMATION
        ========================= --}}
        <div class="form-section-title">
            <i class="fa-solid fa-user-shield me-2"></i> Account Information
        </div>

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <label class="form-label fw-semibold">Full Name</label>
                <input type="text" name="name"
                       value="{{ old('name') }}"
                       class="form-control shadow-sm"
                       placeholder="Enter full name" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email" name="email"
                       value="{{ old('email') }}"
                       class="form-control shadow-sm"
                       placeholder="doctor@example.com" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Phone Number</label>
                <input type="text" name="phone_number"
                       value="{{ old('phone_number') }}"
                       class="form-control shadow-sm"
                       placeholder="09XXXXXXXXX">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password"
                       class="form-control shadow-sm"
                       placeholder="Enter password" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Confirm Password</label>
                <input type="password" name="password_confirmation"
                       class="form-control shadow-sm"
                       placeholder="Re-enter password" required>
            </div>

        </div>


        {{-- ========================
            PROFESSIONAL INFORMATION
        ========================= --}}
        <div class="form-section-title">
            <i class="fa-solid fa-stethoscope me-2"></i> Professional Information
        </div>

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <label class="form-label fw-semibold">Department</label>
                <select name="department_id"
                        class="form-select shadow-sm">
                    <option value="">-- Select Department --</option>

                    @foreach($departments as $department)
                        <option value="{{ $department->id }}"
                                @selected(old('department_id') == $department->id)>
                            {{ $department->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Specialization</label>
                <input type="text" name="specialization"
                       value="{{ old('specialization') }}"
                       class="form-control shadow-sm"
                       placeholder="e.g. Pediatrics, Surgery">
            </div>

        </div>


        {{-- INFO BOX --}}
        <div class="info-box mb-3">
            <i class="fa-solid fa-circle-info me-2 text-primary"></i>
            After creating the doctor, you will be redirected to the
            <strong>Schedule Setup</strong> page.
            A doctor <u>must</u> have a schedule before patients can book appointments.
        </div>


        {{-- SAVE BUTTON --}}
        <div class="d-flex justify-content-end mt-4">
            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                <i class="fa-solid fa-check me-1"></i> Create Doctor
            </button>
        </div>

    </form>

</div>

@endsection
