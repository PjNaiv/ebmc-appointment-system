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
        <h4 class="fw-bold mb-0 text-primary">Doctors</h4>
        <div class="text-muted small">Manage Hospital Doctors</div>
    </div>

    <div class="d-flex align-items-center gap-2">
        <span class="fw-semibold">{{ auth()->user()->name }}</span>
        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
             class="rounded-circle border shadow-sm" width="40">
    </div>
</div>
@endsection



{{-- =========================================
        MAIN CONTENT
========================================= --}}
@section('content')

<style>
    .table-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        padding: 20px;
    }
    .doctor-name {
        font-weight: 600;
        color: #1e293b;
    }
    .badge-dept {
        background: #dbeafe;
        color: #1e3a8a;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.7rem;
        border-radius: 4px;
        padding: 4px 8px;
    }
    .btn-action {
        padding: 6px 10px !important;
        border-radius: 6px !important;
    }
</style>


{{-- SUCCESS NOTIFICATION --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif



{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold text-primary mb-0">Doctors List</h3>

    <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary shadow-sm">
        <i class="fa-solid fa-user-plus me-2"></i> Add Doctor
    </a>
</div>



{{-- TABLE CARD --}}
<div class="table-card">

    @if($doctors->count())

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Doctor</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Specialization</th>
                        <th>Schedule</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($doctors as $doctor)
                        <tr>

                            {{-- DOCTOR NAME + AVATAR --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ $doctor->user->name }}"
                                         class="rounded-circle border me-2 shadow-sm"
                                         width="40" height="40">

                                    <span class="doctor-name">{{ $doctor->user->name }}</span>
                                </div>
                            </td>

                            {{-- EMAIL --}}
                            <td class="text-secondary">{{ $doctor->user->email }}</td>

                            {{-- DEPARTMENT --}}
                            <td>
                                @if($doctor->department)
                                    <span class="badge-dept">
                                        {{ $doctor->department->name }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">Unassigned</span>
                                @endif
                            </td>

                            {{-- SPECIALIZATION --}}
                            <td>{{ $doctor->specialization ?: '—' }}</td>

                            {{-- SCHEDULE --}}
                            <td>
                                @if($doctor->schedule)
                                    <span class="badge bg-success">
                                        {{ strtoupper($doctor->schedule->days) }}
                                    </span>
                                    <div class="small text-muted">
                                        {{ $doctor->schedule->start_time }} - {{ $doctor->schedule->end_time }}
                                    </div>
                                @else
                                    <span class="badge bg-danger">No Schedule</span>
                                    <div class="small text-muted">Cannot accept bookings</div>
                                @endif
                            </td>

                            {{-- ACTIONS --}}
                            <td class="text-end">

                                <div class="btn-group">

                                    {{-- SET SCHEDULE --}}
                                    <a href="{{ route('admin.doctors.schedule', $doctor->id) }}"
                                       class="btn btn-warning btn-sm btn-action">
                                        <i class="fa-solid fa-calendar-week"></i>
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('admin.doctors.edit', $doctor) }}"
                                       class="btn btn-primary btn-sm btn-action">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('admin.doctors.destroy', $doctor) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this doctor?');">
                                        @csrf @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm btn-action">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

    @else
        <p class="text-muted m-0">No doctors found. Click <strong>Add Doctor</strong> to create one.</p>
    @endif

</div>

@endsection
