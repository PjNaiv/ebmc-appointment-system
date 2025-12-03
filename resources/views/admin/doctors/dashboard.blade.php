@extends('layouts.admin')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    .doctor-sidebar {
        width: 250px;
        height: 100vh;
        background: #0d6efd;
        position: fixed;
        top: 0;
        left: 0;
        color: white;
        padding-top: 30px;
        box-shadow: 3px 0 10px rgba(0,0,0,0.15);
        z-index: 100;
    }

    .doctor-sidebar h4 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: bold;
    }

    .doctor-sidebar a {
        display: block;
        padding: 12px 25px;
        font-size: 15px;
        text-decoration: none;
        color: #e0eaff;
        transition: 0.2s;
    }

    .doctor-sidebar a:hover,
    .doctor-sidebar a.active {
        background: rgba(255, 255, 255, 0.22);
        padding-left: 30px;
        color: #fff;
    }

    .doctor-content {
        margin-left: 250px;
        padding: 30px;
    }
</style>

<div class="doctor-sidebar">
    <h4>Doctor Panel</h4>

    <a href="{{ route('doctor.dashboard') }}" class="active">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>

    <a href="{{ route('doctor.appointments.index') }}">
        <i class="bi bi-journal-medical me-2"></i> My Appointments
    </a>
</div>

<div class="doctor-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Doctor Dashboard</h2>
            <p class="text-muted">Welcome back, Dr. {{ $doctor->user->name ?? 'Doctor' }}</p>
        </div>

        <div class="d-flex align-items-center">
            <span class="fw-semibold me-2">Dr. {{ $doctor->user->name }}</span>
            <img src="https://ui-avatars.com/api/?name={{ $doctor->user->name }}" class="rounded-circle" width="45">
        </div>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm text-white bg-primary p-3">
                <h6>Total Appointments</h6>
                <h2>{{ $totalAppointments }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm text-dark bg-warning p-3">
                <h6>Pending</h6>
                <h2>{{ $pendingAppointments }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm text-white bg-success p-3">
                <h6>Today</h6>
                <h2>{{ $todayAppointments }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm text-white bg-danger p-3">
                <h6>Cancelled</h6>
                <h2>{{ $cancelledAppointments }}</h2>
            </div>
        </div>

    </div>

    {{-- Charts --}}
    <div class="row g-4">

        <div class="col-lg-6">
            <div class="card shadow-sm p-3">
                <h5>Weekly Appointment Trend</h5>
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm p-3">
                <h5>Status Breakdown</h5>
                <canvas id="statusChart"></canvas>
            </div>
        </div>

    </div>

</div>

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
            backgroundColor: [
                '#ffc107', '#198754', '#0d6efd', '#dc3545'
            ]
        }]
    }
});
</script>

@endsection
