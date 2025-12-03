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

    <a href="{{ route('admin.doctors.index') }}">
        <i class="fa-solid fa-user-doctor me-2"></i> Doctors
    </a>

    <a href="{{ route('admin.patients.index') }}" class="active">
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
        <h4 class="fw-bold mb-0 text-primary">Patients</h4>
        <span class="text-muted small">Manage registered patients</span>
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
    .patient-name {
        font-weight: 600;
        color: #1e293b;
    }
    .btn-action {
        padding: 6px 10px !important;
        border-radius: 6px !important;
    }
</style>


{{-- SUCCESS MESSAGE --}}
@if(session('success'))
    <div class="alert alert-success shadow-sm">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
    </div>
@endif


{{-- HEADER BAR --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold text-primary mb-0">Patients List</h3>

    <a href="{{ route('admin.patients.create') }}" class="btn btn-primary shadow-sm">
        <i class="fa-solid fa-user-plus me-2"></i> Add New Patient
    </a>
</div>



{{-- MAIN TABLE --}}
<div class="table-card mb-4">

    @if($patients->count())

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Patient</th>
                        <th>Email</th>
                        <th>Date Registered</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                @foreach($patients as $patient)
                    <tr>

                        {{-- PATIENT NAME + AVATAR --}}
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name={{ $patient->name }}"
                                     class="rounded-circle border me-2 shadow-sm"
                                     width="40" height="40">
                                <span class="patient-name">{{ $patient->name }}</span>
                            </div>
                        </td>

                        {{-- EMAIL --}}
                        <td class="text-secondary">{{ $patient->email }}</td>

                        {{-- DATE --}}
                        <td>{{ $patient->created_at->format('M d, Y') }}</td>

                        {{-- ACTIONS --}}
                        <td class="text-end" style="width: 200px;">
                            <div class="btn-group">

                                {{-- EDIT --}}
                                <a href="{{ route('admin.patients.edit', $patient->id) }}"
                                   class="btn btn-primary btn-sm btn-action">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                {{-- DELETE --}}
                                <form action="{{ route('admin.patients.destroy', $patient->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this patient?');">
                                    @csrf @method('DELETE')

                                    <button class="btn btn-danger btn-sm btn-action">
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
        <p class="text-muted m-0">
            No patients found. Click <strong>Add New Patient</strong> to create one.
        </p>
    @endif

</div>


{{-- PAGINATION --}}
<div class="d-flex justify-content-center">
    {{ $patients->links() }}
</div>

@endsection
