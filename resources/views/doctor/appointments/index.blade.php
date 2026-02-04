@extends('layouts.app-bootstrap')

{{-- ============================
        DOCTOR SIDEBAR
============================= --}}
@section('sidebar')
    <h4 class="text-center fw-bold mb-4 text-uppercase small">Doctor Panel</h4>

    <a href="{{ route('doctor.dashboard') }}">
        <i class="fa-solid fa-chart-line me-2"></i> Dashboard
    </a>

    <a href="{{ route('doctor.appointments.index') }}" class="active">
        <i class="fa-solid fa-calendar-check me-2"></i> My Appointments
    </a>
@endsection



{{-- ============================
        NAVBAR TITLE
============================= --}}
@section('navbar')
    <h4 class="fw-bold mb-0 text-primary">My Appointments</h4>
@endsection



{{-- ============================
        MAIN CONTENT
============================= --}}
@section('content')

{{-- FULLCALENDAR CDN --}}
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>


<div class="card shadow-sm p-4 mb-4">
    <h4 class="fw-bold mb-3">
        <i class="fa-solid fa-calendar-week me-2"></i> Weekly Appointment Calendar
    </h4>

    <div id="doctorCalendar"></div>
</div>



{{-- ============================
        APPOINTMENTS TABLE
============================= --}}
<div class="card shadow-sm p-4">
    <h4 class="fw-bold mb-3">
        <i class="fa-solid fa-list me-2"></i> Appointment List
    </h4>

    @if($appointments->isEmpty())
        <p class="text-muted text-center">No appointments assigned to you.</p>
    @else
        <table class="table table-hover align-middle">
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
                        <td>
                            <span class="badge 
                                @if($a->status == 'pending') bg-warning text-dark
                                @elseif($a->status == 'approved') bg-success
                                @elseif($a->status == 'completed') bg-primary
                                @elseif($a->status == 'cancelled') bg-danger
                                @else bg-secondary
                                @endif
                            ">
                                {{ ucfirst($a->status) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>



{{-- ============================
        FULLCALENDAR SCRIPT
============================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    let calendarEl = document.getElementById('doctorCalendar');

    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        slotMinTime: "07:00:00",
        slotMaxTime: "20:00:00",
        nowIndicator: true,
        height: "auto",
        allDaySlot: false,
        eventTimeFormat: { hour: 'numeric', minute: '2-digit', meridiem: true },

        events: "{{ route('doctor.appointments.calendar.data') }}",

        // ============================
        // Appointment Details + Notes
        // ============================
        eventClick: function(info) {

            let appointmentId = info.event.id;

            fetch("/doctor/appointment/" + appointmentId + "/details")
                .then(res => res.json())
                .then(data => {

                    Swal.fire({
                        title: data.name,
                        width: 500,
                        html: `
                            <div class="text-start">

                                <h6 class="mt-2">Patient Information</h6>
                                <hr>
                                <b>Phone:</b> ${data.phone ?? 'N/A'}<br>
                                <b>Age:</b> ${data.age}<br>
                                <b>Sex:</b> ${data.sex}<br>
                                <b>Address:</b> ${data.address ?? 'N/A'}<br>
                                <b>Past Appointments:</b> ${data.past_appointments}<br>
                                <b>Priority:</b> ${data.priority_label}<br>

                                <h6 class="mt-3">Appointment Information</h6>
                                <hr>
                                <b>Date:</b> ${data.appointment_date}<br>
                                <b>Time:</b> ${data.appointment_time}<br>
                                <b>Reason:</b> ${data.reason}<br>
                                <b>Status:</b> ${data.status}<br>
                                <b>Department:</b> ${data.department}<br>

                                <h6 class="mt-3">Doctor Notes</h6>
                                <textarea id="doctorNotesInput" class="form-control" rows="4"
                                    placeholder="Enter notes...">${data.doctor_notes ?? ''}</textarea>
                            </div>
                        `,
                        showCancelButton: true,
                        confirmButtonText: "Save Notes",
                        cancelButtonText: "Close",
                        focusConfirm: false
                    }).then(result => {
                        if (result.isConfirmed) {
                            saveDoctorNotes(appointmentId);
                        }
                    });

                });
        }
    });

    calendar.render();
});



// ============================
// SAVE DOCTOR NOTES (AJAX)
// ============================
function saveDoctorNotes(appointmentId) {

    let notes = document.getElementById("doctorNotesInput").value;

    fetch(`/doctor/appointment/${appointmentId}/save-notes`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ doctor_notes: notes })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: "success",
                title: "Notes Saved!",
                toast: true,
                timer: 2000,
                position: "top-end",
                showConfirmButton: false
            });
        }
    });
}
</script>

@endsection
