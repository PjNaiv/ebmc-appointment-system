@extends('layouts.app-bootstrap')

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



@section('navbar')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0 text-primary">Edit Department</h4>
        <span class="text-muted small">Modify department information</span>
    </div>

    <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary shadow-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Back
    </a>
</div>
@endsection



@section('content')

<style>
    .form-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 25px;
    }
</style>

<div class="form-card">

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


    <form method="POST" action="{{ route('admin.departments.update', $department) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Name</label>
            <input type="text" name="name" class="form-control shadow-sm"
                   value="{{ old('name', $department->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" rows="3"
                      class="form-control shadow-sm">{{ old('description', $department->description) }}</textarea>
        </div>

        <div class="d-flex justify-content-end">
            <button class="btn btn-primary px-4 shadow-sm">
                <i class="fa-solid fa-check me-1"></i> Update Department
            </button>
        </div>

    </form>

</div>

@endsection
