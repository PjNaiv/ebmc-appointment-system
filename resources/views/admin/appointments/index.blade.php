@extends('layouts.app-bootstrap')

{{-- =========================================
        ADMIN SIDEBAR
========================================= --}}
@section('sidebar')
    <h4 class="text-center fw-bold mb-4 text-uppercase small">Admin Panel</h4>

    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-chart-line me-2"></i> Dashboard
    </a>

    <a href="{{ route('admin.appointments.index') }}" class="active">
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
    <div>
        <h4 class="fw-bold mb-0 text-primary">Manage Appointments</h4>
        <div class="text-muted small">View & Process All Appointments</div>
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

@php
    $statuses = [
        'all'       => 'All',
        'pending'   => 'Pending',
        'approved'  => 'Approved',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];
@endphp

<style>
    .filter-btn {
        border-radius: 20px;
        padding: 6px 14px;
        font-size: 0.8rem;
        border: 1px solid #e2e8f0;
        background: white;
        transition: .2s;
        cursor: pointer;
    }
    .filter-btn-active {
        background: #1e40af;
        color: white !important;
        border-color: #1e40af;
    }
    .table-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        padding: 20px;
    }
    .status-badge {
        border-radius: 30px;
        font-size: 0.75rem;
        padding: 6px 12px;
        font-weight: 600;
    }
</style>


{{-- FILTER BAR --}}
<div class="card shadow-sm p-3 mb-3">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="fw-semibold text-secondary">Filter by Status:</span>

        @foreach($statuses as $key => $label)
            @php
                $isActive = ($key === 'all' && !request('status')) || (request('status') === $key);
            @endphp

            <a href="{{ $key === 'all'
                ? route('admin.appointments.index')
                : route('admin.appointments.index', ['status' => $key]) }}"
                class="filter-btn {{ $isActive ? 'filter-btn-active' : '' }}">
                {{ $label }}
            </a>
        @endforeach

    </div>
</div>


{{-- TABLE --}}
<div class="table-card">

    @if($appointments->count())

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Department</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Reason</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>

                <tbody>

                @foreach($appointments as $appointment)
                    <tr class="align-middle">

                        <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>

                        <td>{{ date('g:i A', strtotime($appointment->appointment_time)) }}</td>

                        <td>{{ $appointment->patient->user->name ?? 'N/A' }}</td>

                        <td>{{ $appointment->doctor->user->name ?? 'N/A' }}</td>

                        <td>{{ $appointment->doctor->department->name ?? 'N/A' }}</td>


                        {{-- PRIORITY --}}
                        <td style="width: 160px;">

                            {{-- BADGE --}}
                            @if($appointment->is_emergency)
                                <span class="badge bg-danger text-white status-badge">EMERGENCY</span>
                            @else
                                @switch($appointment->priority_level)
                                    @case('senior')
                                        <span class="badge bg-secondary status-badge">Senior</span>
                                        @break

                                    @case('pregnant')
                                        <span class="badge status-badge" style="background:#d61f6b;color:white;">Pregnant</span>
                                        @break

                                    @case('priority')
                                        <span class="badge bg-primary status-badge">Priority</span>
                                        @break

                                    @default
                                        <span class="badge status-badge" style="background:#e5e7eb;color:#374151;">Normal</span>
                                @endswitch
                            @endif


                            {{-- PRIORITY SELECT --}}
                            <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}" class="mt-1">
                                @csrf @method('PUT')

                                <select name="priority_level"
                                        onchange="this.form.submit()"
                                        class="form-select form-select-sm">
                                    <option value="normal" {{ $appointment->priority_level === 'normal' ? 'selected' : '' }}>Normal</option>
                                    <option value="priority" {{ $appointment->priority_level === 'priority' ? 'selected' : '' }}>Priority</option>
                                    <option value="senior" {{ $appointment->priority_level === 'senior' ? 'selected' : '' }}>Senior</option>
                                    <option value="pregnant" {{ $appointment->priority_level === 'pregnant' ? 'selected' : '' }}>Pregnant</option>
                                </select>
                            </form>


                            {{-- EMERGENCY TOGGLE --}}
                            <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}" class="mt-1">
                                @csrf @method('PUT')
                                <input type="hidden" name="toggle_emergency" value="1">

                                <button class="btn btn-sm w-100 
                                    {{ $appointment->is_emergency ? 'btn-danger' : 'btn-outline-danger' }}">
                                    {{ $appointment->is_emergency ? 'Unset Emergency' : 'Mark Emergency' }}
                                </button>
                            </form>

                        </td>


                        {{-- STATUS --}}
                        <td>
                            <span class="status-badge
                                @if($appointment->status === 'pending') bg-warning text-dark
                                @elseif($appointment->status === 'approved') bg-success
                                @elseif($appointment->status === 'completed') bg-primary
                                @elseif($appointment->status === 'cancelled') bg-danger
                                @else bg-secondary
                                @endif">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </td>


                        {{-- REASON --}}
                        <td style="max-width: 180px;" class="text-truncate" title="{{ $appointment->reason }}">
                            {{ $appointment->reason }}
                        </td>


                        {{-- ACTIONS --}}
                        <td class="text-end" style="width: 220px;">
                            <div class="btn-group">

                                {{-- APPROVE --}}
                                <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="approved">
                                    <button class="btn btn-success btn-sm">Approve</button>
                                </form>

                                {{-- COMPLETE --}}
                                <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="completed">
                                    <button class="btn btn-primary btn-sm">Complete</button>
                                </form>

                                {{-- CANCEL --}}
                                <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}"
                                      onsubmit="return confirm('Cancel this appointment?');">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button class="btn btn-danger btn-sm">Cancel</button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @endforeach

                </tbody>
            </table>
        </div>

    @else
        <p class="text-muted">No appointments found.</p>
    @endif

</div>

@endsection
