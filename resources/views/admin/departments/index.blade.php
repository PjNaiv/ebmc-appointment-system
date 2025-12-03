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

    <a href="{{ route('admin.patients.index') }}">
        <i class="fa-solid fa-hospital-user me-2"></i> Patients
    </a>

    <a href="{{ route('admin.departments.index') }}" class="active">
        <i class="fa-solid fa-building me-2"></i> Departments
    </a>
@endsection



{{-- =========================================
        NAVBAR
========================================= --}}
@section('navbar')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0 text-primary">Departments</h4>
        <span class="text-muted small">Manage hospital departments</span>
    </div>

    <a href="{{ route('admin.departments.create') }}" class="btn btn-primary shadow-sm">
        <i class="fa-solid fa-plus me-2"></i> Add Department
    </a>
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
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 20px;
    }
</style>

@if (session('success'))
    <div class="alert alert-success shadow-sm">
        <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
    </div>
@endif


<div class="table-card mb-4">

    @if($departments->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($departments as $department)
                        <tr>
                            <td class="fw-semibold">{{ $department->name }}</td>
                            <td>{{ $department->description }}</td>

                            <td class="text-end">

                                <div class="btn-group">

                                    {{-- EDIT --}}
                                    <a href="{{ route('admin.departments.edit', $department) }}"
                                       class="btn btn-primary btn-sm px-3">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('admin.departments.destroy', $department) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this department?');">
                                        @csrf @method('DELETE')

                                        <button class="btn btn-danger btn-sm px-3">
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
        <p class="text-muted m-0">No departments found.</p>
    @endif

</div>

@endsection
