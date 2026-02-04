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

    <a href="{{ route('admin.doctors.index') }}" class="active">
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
        <h4 class="fw-bold mb-0 text-primary">Doctor Schedule Setup</h4>
        <span class="text-muted small">Configure availability for {{ $doctor->user->name }}</span>
    </div>

    <a href="{{ route('admin.doctors.index') }}" class="btn btn-secondary shadow-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to List
    </a>
</div>
@endsection



{{-- =========================================
        MAIN CONTENT
========================================= --}}
@section('content')

<style>
    .schedule-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 25px;
    }
    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e3a8a;
        margin-bottom: 12px;
    }
    .info-box {
        border-left: 4px solid #2563eb;
        background: #eef6ff;
        padding: 15px;
        border-radius: 8px;
    }
    .day-check {
        background: #f8fafc;
        padding: 10px 14px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        transition: .2s;
        cursor: pointer;
    }
    .day-check:hover {
        background: #f1f5f9;
    }
    .form-label {
        font-weight: 600;
    }
</style>


{{-- DOCTOR INFO BOX --}}
<div class="info-box mb-4 shadow-sm">
    <strong class="text-primary">
        <i class="fa-solid fa-user-doctor me-2"></i> Doctor:
    </strong>
    {{ $doctor->user->name }} <br>

    <strong class="text-primary">
        <i class="fa-solid fa-building me-2"></i> Department:
    </strong>
    {{ $doctor->department->name ?? '—' }}
</div>



{{-- SCHEDULE FORM --}}
<div class="schedule-card">

    @if (session('success'))
        <div class="alert alert-success shadow-sm">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
        </div>
    @endif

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


    <form method="POST" action="{{ route('admin.doctors.schedule.save', $doctor->id) }}">
        @csrf


        {{-- ===========================
               AVAILABLE DAYS
        ============================ --}}
        <div class="section-title">
            <i class="fa-solid fa-calendar-days me-2"></i>
            Available Days
        </div>

        @php
            $daysList = [
                'monday', 'tuesday', 'wednesday',
                'thursday', 'friday', 'saturday', 'sunday'
            ];
        @endphp

        <div class="row mb-4">
            @foreach($daysList as $day)
                <div class="col-md-3 mb-2">
                    <label class="day-check w-100">
                        <div class="form-check m-0">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="days[]"
                                   value="{{ $day }}"
                                   id="day_{{ $day }}"
                                   @checked(in_array($day, $scheduleDays))>

                            <label class="form-check-label text-capitalize ms-1"
                                   for="day_{{ $day }}">
                                {{ $day }}
                            </label>
                        </div>
                    </label>
                </div>
            @endforeach
        </div>



        {{-- ===========================
               TIME RANGE (8AM–5PM)
        ============================ --}}
        <div class="section-title">
            <i class="fa-solid fa-clock me-2"></i>
            Available Time
        </div>

        @php
            $timeSlots = [
                '08:00','08:30','09:00','09:30',
                '10:00','10:30','11:00','11:30',
                '12:00','12:30','13:00','13:30',
                '14:00','14:30','15:00','15:30',
                '16:00','16:30','17:00'
            ];
        @endphp

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <label class="form-label">Start Time</label>
                <select name="start_time" class="form-select shadow-sm" required>
                    @foreach($timeSlots as $t)
                        <option value="{{ $t }}"
                            @if(isset($schedule) && $schedule->start_time == $t) selected @endif>
                            {{ date("g:i A", strtotime($t)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">End Time</label>
                <select name="end_time" class="form-select shadow-sm" required>
                    @foreach($timeSlots as $t)
                        <option value="{{ $t }}"
                            @if(isset($schedule) && $schedule->end_time == $t) selected @endif>
                            {{ date("g:i A", strtotime($t)) }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>


        {{-- ===========================
               SLOT DURATION
        ============================ --}}
        <div class="section-title">
            <i class="fa-solid fa-stopwatch me-2"></i>
            Slot Duration
        </div>

        <div class="mb-4">
            <label class="form-label">Minutes per Patient</label>
            @php
                $durations = [10, 15, 20, 30, 60];
                $current = $schedule->slot_duration ?? 30;
            @endphp

            <select name="slot_duration" class="form-select shadow-sm" required>
                @foreach($durations as $d)
                    <option value="{{ $d }}" @selected((int)$current === (int)$d)>
                        {{ $d }} minutes
                    </option>
                @endforeach
            </select>
        </div>



        {{-- ===========================
            BOOKING LIMIT
        ============================ --}}
        <div class="section-title">
            <i class="fa-solid fa-users-line me-2"></i>
            Booking Limit
        </div>

        <div class="mb-4">
            <label class="form-label">Maximum Appointments Per Day</label>
            <input type="number" name="max_per_day"
                   value="{{ $schedule->max_per_day ?? '' }}"
                   class="form-control shadow-sm"
                   min="1" required>
        </div>



        {{-- SAVE BUTTON --}}
        <div class="d-flex justify-content-end mt-4">
            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                <i class="fa-solid fa-check me-1"></i>
                Save Schedule
            </button>
        </div>

    </form>

</div>

@endsection
