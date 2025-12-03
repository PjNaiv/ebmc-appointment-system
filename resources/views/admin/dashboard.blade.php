@extends('layouts.app-bootstrap')

@section('sidebar')
    <h4 class="text-center fw-bold mb-4 text-uppercase small">Admin Panel</h4>

    <a href="{{ route('admin.dashboard') }}" class="active">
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

    <a href="{{ route('admin.departments.index') }}">
        <i class="fa-solid fa-building me-2"></i> Departments
    </a>
@endsection


@section('navbar')
    <h4 class="fw-bold mb-0 text-primary">Admin Dashboard</h4>
    <div class="text-muted small">EBMC Virac Hospital Management</div>
@endsection



@section('content')

<style>
    .metric-card {
        border-radius: 10px;
        padding: 18px 22px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: all .2s ease;
    }
    .metric-card:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }
    .metric-card h1 {
        font-size: 2.4rem;
        font-weight: 900;
        color: #1e40af;
    }
    .metric-label {
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.045em;
        color: #475569;
        font-weight: 600;
    }
    .metric-icon {
        font-size: 46px;
        opacity: 0.15;
        position: absolute;
        right: 18px;
        bottom: 12px;
        color: #1e3a8a;
    }
    .chart-card {
        border-radius: 10px;
        padding: 20px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 6px rgba(0,0,0,0.05);
    }
    .chart-card h5 {
        font-weight: 700;
        color: #1e3a8a;
    }
    .activity-list li {
        padding: 4px 0;
        font-size: 0.9rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .activity-list li:last-child {
        border-bottom: none;
    }
</style>



<!-- METRIC CARDS -->
<div class="row mb-4">

    <div class="col-md-3 mb-3 position-relative">
        <div class="metric-card">
            <div class="metric-label">TOTAL DOCTORS</div>
            <h1>{{ $totalDoctors }}</h1>
            <i class="fa-solid fa-user-doctor metric-icon"></i>
        </div>
    </div>

    <div class="col-md-3 mb-3 position-relative">
        <div class="metric-card">
            <div class="metric-label">TOTAL PATIENTS</div>
            <h1>{{ $totalPatients }}</h1>
            <i class="fa-solid fa-hospital-user metric-icon"></i>
        </div>
    </div>

    <div class="col-md-3 mb-3 position-relative">
        <div class="metric-card">
            <div class="metric-label">DEPARTMENTS</div>
            <h1>{{ $departments }}</h1>
            <i class="fa-solid fa-building metric-icon"></i>
        </div>
    </div>

    <div class="col-md-3 mb-3 position-relative">
        <div class="metric-card">
            <div class="metric-label">TODAY'S APPOINTMENTS</div>
            <h1>{{ $todayAppointments }}</h1>
            <i class="fa-solid fa-calendar-day metric-icon"></i>
        </div>
    </div>

</div>



<!-- CHARTS -->
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="chart-card">
            <h5>Monthly Appointments</h5>
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="chart-card">
            <h5>Appointments by Department</h5>
            <canvas id="deptChart"></canvas>
        </div>
    </div>
</div>



<!-- STATUS + ACTIVITY -->
<div class="row">
    <div class="col-md-6 mb-3">
        <div class="chart-card">
            <h5>Status Distribution</h5>
            <canvas id="statusChart"></canvas>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="chart-card">
            <h5>Recent Activity</h5>

            <ul class="activity-list list-unstyled">
                @foreach ($logs as $log)
                    <li>{{ $log }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

@endsection



@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const monthlyData = @json($monthlyAppointments);
    const deptData = @json($departmentAppointmentCounts);
    const statusData = @json($statusDistribution);

    new Chart(document.getElementById('monthlyChart'), {
        type: 'line',
        data: {
            labels: Object.keys(monthlyData),
            datasets: [{
                label: 'Appointments',
                data: Object.values(monthlyData),
                borderColor: '#1e40af',
                backgroundColor: 'rgba(30,64,175,0.15)',
                fill: true,
                tension: 0.4
            }]
        }
    });

    new Chart(document.getElementById('deptChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(deptData),
            datasets: [{
                data: Object.values(deptData),
                backgroundColor: '#1e3a8a'
            }]
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'pie',
        data: {
            labels: Object.keys(statusData),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: ['#1e40af','#16a34a','#eab308','#dc2626']
            }]
        }
    });
</script>
@endpush
