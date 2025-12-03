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
        TOP NAVBAR (TITLE ONLY)
====================================== --}}
@section('navbar')
    <h4 class="fw-bold mb-0 text-primary">My Appointments</h4>
    <div class="text-muted small">Appointment History</div>
@endsection



{{-- ======================================
        MAIN CONTENT
====================================== --}}
@section('content')

<style>
    .appt-card {
        border-radius: 12px;
        padding: 22px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    thead th {
        white-space: nowrap;
        font-size: .85rem;
        text-transform: uppercase;
        letter-spacing: .04em;
    }
</style>

<div class="appt-card">

    <h5 class="fw-bold mb-4 text-primary">
        <i class="fa-solid fa-calendar-check me-2"></i>
        Appointment History
    </h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Doctor</th>
                    <th>Status</th>
                    <th>Priority</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($appointments as $appt)
                    <tr>
                        <td class="fw-semibold">{{ $appt->appointment_date }}</td>
                        <td>{{ $appt->appointment_time }}</td>
                        <td>Dr. {{ $appt->doctor->user->name }}</td>

                        <td>
                            <span class="badge px-3 py-2
                                @if($appt->status == 'pending') bg-warning text-dark
                                @elseif($appt->status == 'approved') bg-success
                                @elseif($appt->status == 'cancelled') bg-danger
                                @endif">
                                {{ ucfirst($appt->status) }}
                            </span>
                        </td>

                        <td>
                            @php
                                $pri = strtolower($appt->priority);
                                $class = match($pri) {
                                    'senior' => 'bg-secondary',
                                    'pregnant' => 'bg-pink text-white',
                                    default => 'bg-primary'
                                };
                            @endphp

                            <span class="badge px-3 py-2 {{ $class }}">
                                {{ ucfirst($appt->priority) }}
                            </span>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            No appointments found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
