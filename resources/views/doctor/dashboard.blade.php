@extends('layouts.app-bootstrap')

{{-- ============================
     DOCTOR SIDEBAR
============================ --}}
@section('sidebar')
    <h4 class="text-center fw-bold mb-4">Doctor Panel</h4>

    <a href="{{ route('doctor.dashboard') }}" class="active">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>

    <a href="{{ route('doctor.appointments.index') }}">
        <i class="bi bi-journal-medical me-2"></i> My Appointments
    </a>
@endsection



{{-- ============================
     TOP NAVBAR
============================ --}}
@section('navbar')
<nav class="navbar navbar-light bg-white shadow-sm px-4 py-2">
    <h4 class="fw-semibold mb-0">Doctor Dashboard</h4>

    <div class="d-flex align-items-center">
        <span class="fw-semibold me-2">Dr. {{ $doctor->user->name }}</span>
        <img src="https://ui-avatars.com/api/?name={{ $doctor->user->name }}"
             class="rounded-circle" width="40">
    </div>
</nav>
@endsection



{{-- ============================
     MAIN CONTENT
============================ --}}
@section('content')

<!-- Metric Cards -->
<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="metric-card bg-blue">
            <h6>Total Appointments</h6>
            <h2 class="fw-bold">{{ $totalAppointments }}</h2>
            <i class="bi bi-journal-medical metric-icon"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="metric-card bg-yellow text-dark">
            <h6>Pending</h6>
            <h2 class="fw-bold">{{ $pendingAppointments }}</h2>
            <i class="bi bi-hourglass-split metric-icon"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="metric-card bg-green">
            <h6>Today</h6>
            <h2 class="fw-bold">{{ $todayAppointments }}</h2>
            <i class="bi bi-calendar-event metric-icon"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="metric-card bg-red">
            <h6>Cancelled</h6>
            <h2 class="fw-bold">{{ $cancelledAppointments ?? 0 }}</h2>
            <i class="bi bi-x-circle metric-icon"></i>
        </div>
    </div>

</div>


<!-- Charts -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm p-3">
            <h5 class="fw-semibold mb-3">Weekly Appointment Trend</h5>
            <canvas id="weeklyChart"></canvas>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm p-3">
            <h5 class="fw-semibold mb-3">Status Breakdown</h5>
            <canvas id="statusChart"></canvas>
        </div>
    </div>
</div>


<!-- NEXT APPOINTMENT -->
<div class="card shadow-sm p-4 mb-4 bg-primary text-white">
    <h5 class="fw-semibold mb-3">Next Appointment</h5>

    @if($nextAppointment)
        <div class="d-flex justify-content-between">
            <div>
                <h4 class="fw-bold">{{ $nextAppointment->patient->user->name ?? 'Unknown Patient' }}</h4>
                <p class="mb-0">📅 {{ $nextAppointment->appointment_date->format('M d, Y') }}</p>
                <p>⏰ {{ date('g:i A', strtotime($nextAppointment->appointment_time)) }}</p>
                <p class="mb-0">📄 {{ $nextAppointment->reason }}</p>
            </div>

            <span class="badge bg-dark px-3 py-2 fs-6 text-capitalize">
                {{ $nextAppointment->status }}
            </span>
        </div>
    @else
        <p class="text-white-75">No upcoming appointments.</p>
    @endif
</div>


<!-- TODAY'S APPOINTMENTS -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="fw-bold mb-0">Today's Appointments</h5>
        <small class="text-muted">{{ date('M d, Y') }}</small>
    </div>

    <div class="card-body">

        @if($todayList->count())
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Patient</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($todayList as $appt)
                        <tr>
                            <td>{{ $appt->patient->user->name }}</td>
                            <td>{{ date('g:i A', strtotime($appt->appointment_time)) }}</td>
                            <td>
                                @php
                                    $colors = [
                                        'pending' => 'bg-warning text-dark',
                                        'approved' => 'bg-success',
                                        'completed' => 'bg-primary',
                                        'cancelled' => 'bg-danger',
                                        'declined' => 'bg-danger',
                                    ];
                                @endphp

                                <span class="badge {{ $colors[$appt->status] ?? 'bg-secondary' }}">
                                    {{ ucfirst($appt->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        @else
            <p class="text-muted">No appointments today.</p>
        @endif

    </div>
</div>


<!-- VIEW ALL BUTTON -->
<div class="card shadow-sm p-4 mb-5 d-flex justify-content-between align-items-center">
    <div>
        <h5 class="fw-bold">View All Appointments</h5>
        <p class="text-muted">See all your schedule in one place.</p>
    </div>

    <a href="{{ route('doctor.appointments.index') }}" class="btn btn-primary px-4 py-2">
        View All →
    </a>
</div>

@endsection



{{-- ============================
     SCRIPTS
============================ --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('weeklyChart'), {
    type: 'line',
    data: {
        labels: @json(array_keys($weeklyData)),
        datasets: [{
            label: 'Appointments',
            data: @json(array_values($weeklyData)),
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13,110,253,0.2)',
            fill: true,
            tension: 0.4
        }]
    }
});

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Approved', 'Completed', 'Cancelled'],
        datasets: [{
            data: [
                {{ $pendingAppointments }},
                {{ $approvedAppointments }},
                {{ $completedAppointments }},
                {{ $cancelledAppointments }}
            ],
            backgroundColor: ['#ffc107', '#198754', '#0d6efd', '#dc3545']
        }]
    }
});
</script>
@endpush
