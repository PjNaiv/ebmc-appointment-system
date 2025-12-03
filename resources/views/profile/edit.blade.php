@extends('layouts.app-bootstrap')

{{-- ======================================
        SIDEBAR
====================================== --}}
@section('sidebar')
    <h4 class="text-center fw-bold mb-4">Patient Panel</h4>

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
    {{-- ❌ No logout here — navbar handles it, same as admin --}}
@endsection



{{-- ======================================
        NAVBAR  (TITLE ONLY – layout shows user + logout)
====================================== --}}
@section('navbar')
    <h4 class="fw-semibold mb-0">My Profile</h4>
    <div class="small text-muted">Manage your personal account</div>
@endsection



{{-- ======================================
        MAIN CONTENT
====================================== --}}
@section('content')

<style>
    .section-title {
        font-weight: 700;
        color: #1e3a8a;
        margin-bottom: 6px;
    }
    .small-label {
        font-size: .83rem;
        font-weight: 600;
        color: #475569;
    }
</style>

<div class="container" style="max-width: 820px;">


    {{-- ======================================
            PROFILE HEADER CARD
    ======================================= --}}
    <div class="card shadow-sm p-4 mb-4 text-center border-0"
         style="background: linear-gradient(135deg, #e3ecff, #ffffff); border-left: 4px solid #1e40af;">

        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
             class="rounded-circle shadow-sm mb-3" width="85">

        <h4 class="fw-bold text-primary mb-0">{{ auth()->user()->name }}</h4>
        <div class="text-muted">{{ auth()->user()->email }}</div>
    </div>



    {{-- ======================================
            PROFILE INFORMATION
    ======================================= --}}
    <div class="card shadow-sm p-4 mb-4">
        <h5 class="section-title">Profile Information</h5>
        <p class="text-muted">Update your personal information.</p>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            <div class="mb-3">
                <label class="small-label">Full Name</label>
                <input type="text" class="form-control"
                       name="name" value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="small text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="small-label">Email Address</label>
                <input type="email" class="form-control"
                       name="email" value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="small text-danger">{{ $message }}</div> @enderror
            </div>

            <button class="btn btn-primary px-4 mt-2">
                <i class="fa-solid fa-save me-1"></i> Save Changes
            </button>
        </form>
    </div>



    {{-- ======================================
            PASSWORD UPDATE
    ======================================= --}}
    <div class="card shadow-sm p-4 mb-4">
        <h5 class="section-title">Update Password</h5>
        <p class="text-muted">Use a secure password to protect your account.</p>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('put')

            <div class="mb-3">
                <label class="small-label">Current Password</label>
                <input type="password" class="form-control" name="current_password">
                @error('current_password') <div class="small text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="small-label">New Password</label>
                <input type="password" class="form-control" name="password">
                @error('password') <div class="small text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="small-label">Confirm Password</label>
                <input type="password" class="form-control" name="password_confirmation">
            </div>

            <button class="btn btn-primary px-4 mt-2">
                <i class="fa-solid fa-lock me-1"></i> Update Password
            </button>
        </form>
    </div>



    {{-- ======================================
            ACCOUNT DELETION
    ======================================= --}}
    <div class="card shadow-sm p-4 mb-5 border-danger border-start">
        <h5 class="fw-bold text-danger">Delete Account</h5>
        <p class="text-muted mb-2">Permanently remove your account and all associated data.</p>

        <button class="btn btn-danger px-4" data-bs-toggle="modal" data-bs-target="#deleteModal">
            <i class="fa-solid fa-trash me-1"></i> Delete Account
        </button>
    </div>


</div>



{{-- ======================================
        DELETE ACCOUNT MODAL
====================================== --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('profile.destroy') }}" class="modal-content">
        @csrf
        @method('delete')

        <div class="modal-header">
            <h5 class="modal-title text-danger fw-bold">Delete Account</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
            <p class="text-muted mb-2">
                To proceed, enter your password.
            </p>

            <input type="password" name="password" class="form-control" placeholder="Password">

            @error('password')
                <div class="small text-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                Cancel
            </button>
            <button type="submit" class="btn btn-danger">
                Confirm Delete
            </button>
        </div>
    </form>
  </div>
</div>

@endsection
