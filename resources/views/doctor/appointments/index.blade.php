@extends('layouts.app-bootstrap')

@section('sidebar')
    <h4 class="text-center fw-bold mb-4 text-uppercase small">Doctor Panel</h4>

    <a href="{{ route('doctor.dashboard') }}">
        <i class="fa-solid fa-chart-line me-2"></i> Dashboard
    </a>

    <a href="{{ route('doctor.appointments.index') }}" class="active">
        <i class="fa-solid fa-calendar-check me-2"></i> My Appointments
    </a>
@endsection

@section('navbar')
    <h4 class="fw-bold mb-0 text-primary">My Appointments</h4>
@endsection

@section('content')

<div class="card shadow-sm p-4">

    @if($appointments->isEmpty())
        <p class="text-muted text-center">No appointments assigned to you.</p>
    @else

        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Reason</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($appointments as $a)
                    <tr>
                        <td>{{ $a->patient->user->name }}</td>
                        <td>{{ $a->appointment_date->format('F d, Y') }}</td>
                        <td>{{ date('g:i A', strtotime($a->appointment_time)) }}</td>
                        <td>{{ $a->reason }}</td>
                        <td class="fw-bold text-capitalize">{{ $a->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endif

</div>

@endsection
