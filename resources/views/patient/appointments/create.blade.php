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
        NAVBAR
====================================== --}}
@section('navbar')
    <h4 class="fw-bold mb-0 text-primary">Book Appointment</h4>
    <div class="text-muted small">Select department, doctor, and schedule</div>
@endsection



{{-- ======================================
        MAIN CONTENT
====================================== --}}
@section('content')

<style>
    .booking-card {
        border-radius: 12px;
        padding: 32px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .step-label {
        font-weight: 700;
        color: #1e3a8a;
    }
    .alert-info {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1e40af;
        border-radius: 8px;
    }
</style>


<div class="booking-card mx-auto" style="max-width: 720px;">

    <h4 class="fw-bold mb-4 text-primary">
        <i class="fa-solid fa-calendar-plus me-2"></i>
        Book an Appointment
    </h4>

    {{-- STEP 1 --}}
    <div class="mb-4">
        <label class="step-label">Step 1: Select Department</label>
        <select id="department" class="form-select mt-2">
            <option value="">Select Department</option>
            @foreach ($departments as $d)
                <option value="{{ $d->id }}">{{ $d->name }}</option>
            @endforeach
        </select>
    </div>

    {{-- STEP 2 --}}
    <div class="mb-4">
        <label class="step-label">Step 2: Select Doctor</label>
        <select id="doctor" class="form-select mt-2" disabled>
            <option value="">Select Doctor</option>
        </select>
    </div>

    {{-- STEP 3 --}}
    <div class="mb-4 d-none" id="schedule-box">
        <label class="step-label">Doctor Availability</label>
        <div class="alert alert-info mt-2">
            <div id="days"></div>
            <div id="time"></div>
            <div id="limit"></div>
        </div>
    </div>

    {{-- STEP 4 --}}
    <div class="mb-4">
        <label class="step-label">Step 4: Appointment Date</label>
        <input type="date" id="date" class="form-control mt-2" disabled>
    </div>

    {{-- STEP 5 --}}
    <div class="mb-4">
        <label class="step-label">Step 5: Time Slot</label>
        <select id="time-select" class="form-select mt-2" disabled>
            <option value="">Select Time</option>
        </select>
    </div>

    {{-- STEP 6 --}}
    <div class="mb-4">
        <label class="step-label">Step 6: Reason for Visit</label>
        <textarea id="reason" class="form-control mt-2" rows="3"
                  placeholder="Describe your concern..." disabled></textarea>
    </div>

    {{-- SUBMIT --}}
    <form method="POST" action="{{ route('patient.appointments.store') }}" id="finalForm">
        @csrf
        <input type="hidden" name="department_id" id="final_department">
        <input type="hidden" name="doctor_id" id="final_doctor">
        <input type="hidden" name="appointment_date" id="final_date">
        <input type="hidden" name="appointment_time" id="final_time">
        <input type="hidden" name="reason" id="final_reason">

        {{-- 🔥 button always clickable; server-side will validate --}}
        <button type="submit" class="btn btn-primary w-100 py-2" id="submitBtn">
            Confirm Appointment
        </button>
    </form>

</div>



{{-- ===========================
       JAVASCRIPT LOGIC
=========================== --}}
<script>
let schedule = null;

// LOAD DOCTORS
document.getElementById('department').addEventListener('change', async function () {

    let deptId = this.value;
    const doctorSelect = document.getElementById('doctor');
    doctorSelect.innerHTML = '<option>Loading...</option>';
    doctorSelect.disabled = true;

    if (!deptId) return;

    const res = await fetch(`/doctors-by-department/${deptId}`);
    const data = await res.json();

    doctorSelect.innerHTML = '<option value="">Select Doctor</option>';
    data.forEach(d => {
        doctorSelect.innerHTML += `<option value="${d.id}">Dr. ${d.name}</option>`;
    });

    doctorSelect.disabled = false;
});


// LOAD SCHEDULE
document.getElementById('doctor').addEventListener('change', async function () {

    const doctorId = this.value;
    if (!doctorId) return;

    const res = await fetch(`/patient/appointments/schedule/${doctorId}`);
    schedule = await res.json();

    if (!schedule) {
        alert("This doctor has no schedule.");
        document.getElementById('schedule-box').classList.add('d-none');
        document.getElementById('date').disabled = true;
        document.getElementById('time-select').disabled = true;
        document.getElementById('reason').disabled = true;
        return;
    }

    // Display AM/PM times using model accessors
    let startAMPM = schedule.start_time_ampm ?? schedule.start_time;
    let endAMPM   = schedule.end_time_ampm ?? schedule.end_time;

    document.getElementById('schedule-box').classList.remove('d-none');

    document.getElementById('days').innerHTML =
        "<strong>Days:</strong> " + schedule.days_array.join(', ').replace(/\b\w/g, c => c.toUpperCase());

    document.getElementById('time').innerHTML =
        "<strong>Time:</strong> " + startAMPM + " - " + endAMPM;

    document.getElementById('limit').innerHTML =
        "<strong>Max Per Day:</strong> " + schedule.max_per_day;

    document.getElementById('date').disabled = false;
});


// DATE VALIDATION + LOAD BOOKED TIMES
document.getElementById('date').addEventListener('change', async function () {

    if (!schedule) return;

    const chosen = new Date(this.value);
    const today = new Date();
    today.setHours(0,0,0,0);

    if (chosen < today) {
        alert("You cannot book a past date.");
        this.value = "";
        return;
    }

    const dayName = chosen.toLocaleString('en-US', { weekday: 'long' }).toLowerCase();
    const allowed = schedule.days_array;

    if (!allowed.includes(dayName)) {
        alert("Doctor is unavailable on this day.");
        this.value = "";
        return;
    }

    const doctorId = document.getElementById('doctor').value;
    const res = await fetch(`/patient/appointments/booked/${doctorId}/${this.value}`);
    const booked = await res.json();

    if (booked.length >= schedule.max_per_day) {
        alert("Sorry, this day is fully booked.");
        this.value = "";
        return;
    }

    generateTimes(schedule.start_time, schedule.end_time, booked);

    document.getElementById('time-select').disabled = false;
    document.getElementById('reason').disabled = false;
});


// ===============================
// TIME SLOT GENERATOR (AM/PM)
// ===============================
function generateTimes(start, end, bookedTimes = []) {

    let select = document.getElementById('time-select');
    select.innerHTML = '<option value="">Select Time</option>';

    let [sh, sm] = start.split(':').map(Number);
    let [eh, em] = end.split(':').map(Number);

    let cur = sh * 60 + sm;
    let stop = eh * 60 + em;

    while (cur < stop) {

        let h = Math.floor(cur / 60);
        let m = cur % 60;
        let mm = String(m).padStart(2, '0');

        // 12-hour AM/PM display
        let suffix = h >= 12 ? "PM" : "AM";
        let h12 = (h % 12) || 12;
        let display = `${h12}:${mm} ${suffix}`;

        // 24-hour value sent to backend
        let value = `${String(h).padStart(2, '0')}:${mm}`;

        if (bookedTimes.includes(value)) {
            select.innerHTML += `<option value="${value}" disabled>${display} (Booked)</option>`;
        } else {
            select.innerHTML += `<option value="${value}">${display}</option>`;
        }

        cur += 30;
    }
}



// SUBMIT: copy visible selections into hidden fields
document.getElementById('finalForm').addEventListener('submit', function () {
    document.getElementById('final_department').value = document.getElementById('department').value;
    document.getElementById('final_doctor').value = document.getElementById('doctor').value;
    document.getElementById('final_date').value = document.getElementById('date').value;
    document.getElementById('final_time').value = document.getElementById('time-select').value;
    document.getElementById('final_reason').value = document.getElementById('reason').value;
});
</script>

@endsection
