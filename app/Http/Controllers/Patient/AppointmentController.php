<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\SmsService;
use App\Models\SmsLog;
use Carbon\Carbon;
use Illuminate\Database\QueryException;

class AppointmentController extends Controller
{
    /* -----------------------------------------
     * PATIENT APPOINTMENT LIST
     * ----------------------------------------- */
    public function index()
    {
        $patient = Auth::user()->patient;

        $appointments = Appointment::with(['doctor.user', 'department'])
            ->where('patient_id', $patient->id)
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->get();

        return view('patient.appointments.index', compact('appointments'));
    }

    /* -----------------------------------------
     * SHOW CREATE FORM
     * ----------------------------------------- */
    public function create()
    {
        $patient = Auth::user()->patient;
        $departments = Department::all();

        return view('patient.appointments.create', compact('patient', 'departments'));
    }

    /* -----------------------------------------
     * STORE NEW APPOINTMENT + SEND SMS
     * ----------------------------------------- */
    public function store(Request $request, SmsService $smsService)
    {
        $request->validate([
            'doctor_id'         => 'required|exists:doctors,id',
            'department_id'     => 'required|exists:departments,id',
            'appointment_date'  => 'required|date',
            'appointment_time'  => 'required|string',
            'reason'            => 'required|string',
        ]);

        $patient = Auth::user()->patient;

        if (!$patient) {
            abort(403, 'No patient record attached to this user.');
        }

        $doctor = Doctor::with('schedule')->findOrFail($request->doctor_id);

        /* -------------------------------------------------------
         * SERVER-SIDE SCHEDULE ENFORCEMENT
         * ------------------------------------------------------- */
        $schedule = $doctor->schedule ?? null;

        if (!$schedule) {
            return back()
                ->withInput()
                ->withErrors(['doctor_id' => 'This doctor has no schedule configured.']);
        }

        $appointmentDate = Carbon::parse($request->appointment_date);
        $appointmentTime = (string) $request->appointment_time;

        if ($appointmentDate->lt(Carbon::today())) {
            return back()
                ->withInput()
                ->withErrors(['appointment_date' => 'You cannot book an appointment in the past.']);
        }

        $dayName = $appointmentDate->format('l');

        $daysRaw = $schedule->days ?? [];
        if (is_string($daysRaw)) {
            $decoded = json_decode($daysRaw, true);
            $days = is_array($decoded) ? $decoded : array_map('trim', explode(',', $daysRaw));
        } elseif (is_array($daysRaw)) {
            $days = $daysRaw;
        } else {
            $days = [];
        }

        $daysNormalized = array_map(fn ($d) => strtolower(trim((string)$d)), $days);

        if (!in_array(strtolower($dayName), $daysNormalized, true)) {
            return back()
                ->withInput()
                ->withErrors(['appointment_date' => 'Selected date is not within the doctor’s available days.']);
        }

        $start = substr((string) $schedule->start_time, 0, 5);
        $end   = substr((string) $schedule->end_time, 0, 5);

        $appointmentTimeNorm = substr($appointmentTime, 0, 5);

        if ($appointmentTimeNorm < $start || $appointmentTimeNorm >= $end) {
            return back()
                ->withInput()
                ->withErrors(['appointment_time' => 'Selected time is outside the doctor’s available hours.']);
        }

        $slotMinutes = (int) ($schedule->slot_duration ?? 0);
        if ($slotMinutes > 0) {
            $timeParts = explode(':', $appointmentTimeNorm);
            $startParts = explode(':', $start);

            if (count($timeParts) >= 2 && count($startParts) >= 2) {
                [$h, $m] = [intval($timeParts[0]), intval($timeParts[1])];
                [$sh, $sm] = [intval($startParts[0]), intval($startParts[1])];

                $totalMinutes = ($h * 60) + $m;
                $startMinutes = ($sh * 60) + $sm;

                if ((($totalMinutes - $startMinutes) % $slotMinutes) !== 0) {
                    return back()
                        ->withInput()
                        ->withErrors(['appointment_time' => 'Selected time does not match the doctor’s time slot interval.']);
                }
            }
        }

        $maxPerDay = (int) ($schedule->max_per_day ?? 0);
        if ($maxPerDay > 0) {
            $countForDay = Appointment::query()
                ->where('doctor_id', $doctor->id)
                ->whereDate('appointment_date', $appointmentDate->toDateString())
                ->whereIn('status', ['pending', 'approved'])
                ->count();

            if ($countForDay >= $maxPerDay) {
                return back()
                    ->withInput()
                    ->withErrors(['appointment_date' => 'This doctor is fully booked for the selected date.']);
            }
        }
        /* -------------------------------------------------------
         * END SCHEDULE ENFORCEMENT
         * ------------------------------------------------------- */

        // UX pre-check (still useful, but DB enforces too)
        $alreadyBooked = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $appointmentTimeNorm)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($alreadyBooked) {
            return back()
                ->withInput()
                ->withErrors([
                    'appointment_time' => 'This time slot is already booked for the selected doctor.',
                ]);
        }

        // ✅ STEP 6: Prevent patient from having multiple active appointments on same date
        $patientHasActiveSameDay = Appointment::query()
            ->where('patient_id', $patient->id)
            ->whereDate('appointment_date', $appointmentDate->toDateString())
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($patientHasActiveSameDay) {
            return back()
                ->withInput()
                ->withErrors([
                    'appointment_date' => 'You already have an active appointment on this date. Please choose another date or cancel your existing appointment.',
                ]);
        }

        // Priority rules
        $priority = 'normal';
        $age = null;

        if ($patient->birthdate) {
            $birthdate = $patient->birthdate instanceof Carbon
                ? $patient->birthdate
                : Carbon::parse($patient->birthdate);

            $age = $birthdate->age;
        }

        if (!is_null($age) && $age >= 60) {
            $priority = 'senior';
        }

        if ($patient->sex === 'female' && $patient->is_pregnant) {
            $priority = 'pregnant';
        }

        // Create appointment (race-condition safe: DB unique index will throw 1062)
        try {
            $appointment = Appointment::create([
                'patient_id'        => $patient->id,
                'doctor_id'         => $request->doctor_id,
                'department_id'     => $request->department_id,
                'appointment_date'  => $request->appointment_date,
                'appointment_time'  => $appointmentTimeNorm,
                'reason'            => $request->reason,
                'priority'          => $priority,
                'status'            => 'pending',
            ]);
        } catch (QueryException $e) {
            if ((int)($e->errorInfo[1] ?? 0) === 1062) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'appointment_time' => 'This time slot was just booked. Please choose another time.',
                    ]);
            }
            throw $e;
        }

        // Send SMS if patient has phone number (type + no duplicates)
        $user = $patient->user;

        if ($user && $user->phone_number) {
            $doctorName = $appointment->doctor->user->name ?? 'your doctor';

            $message = "EBMC: Your appointment request with Dr. {$doctorName} " .
                "on " . date('F d, Y', strtotime($appointment->appointment_date)) .
                " at {$appointment->appointment_time} has been submitted and is now pending review.";

            $type = 'appointment_created';

            $alreadySent = SmsLog::query()
                ->where('appointment_id', $appointment->id)
                ->where('type', $type)
                ->where('status', 'sent')
                ->exists();

            if (!$alreadySent) {
                $log = SmsLog::create([
                    'appointment_id' => $appointment->id,
                    'type'           => $type,
                    'phone_number'   => $user->phone_number,
                    'message'        => $message,
                    'status'         => 'pending',
                ]);

                try {
                    $smsService->send($user->phone_number, $message, $log);
                } catch (\Throwable $e) {
                    $log->update([
                        'status'        => 'failed',
                        'error_message' => $e->getMessage(),
                    ]);
                }
            }
        }

        return redirect()
            ->route('patient.appointments.index')
            ->with('success', 'Your appointment request has been submitted.');
    }

    /* -----------------------------------------
     * CANCEL APPOINTMENT
     * ----------------------------------------- */
    public function cancel(Request $request, Appointment $appointment)
    {
        $patient = Auth::user()->patient;

        if (!$patient || $appointment->patient_id !== $patient->id) {
            abort(403, 'Unauthorized');
        }

        if (!in_array($appointment->status, ['pending', 'approved'], true)) {
            return back()->with('error', 'This appointment can no longer be cancelled.');
        }

        $appointment->status = 'cancelled';
        $appointment->save();

        return back()->with('success', 'Appointment cancelled successfully.');
    }

    /* -----------------------------------------
     * AJAX: GET BOOKED TIMES FOR DOCTOR+DATE
     * ----------------------------------------- */
    public function bookedTimes($doctorId, $date)
    {
        $times = Appointment::query()
            ->where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $date)
            ->whereIn('status', ['pending', 'approved'])
            ->pluck('appointment_time')
            ->map(function ($t) {
                return substr((string) $t, 0, 5);
            })
            ->values();

        return response()->json($times);
    }

    /* -----------------------------------------
     * AJAX: DOCTOR SCHEDULE API
     * ----------------------------------------- */
    public function doctorSchedule(Doctor $doctor)
    {
        $s = $doctor->schedule;
        if (!$s) {
            return response()->json(null);
        }

        return response()->json([
            'days_array'      => $s->days_array,
            'start_time'      => substr((string) $s->start_time, 0, 5),
            'end_time'        => substr((string) $s->end_time, 0, 5),
            'start_time_ampm' => $s->start_time_ampm,
            'end_time_ampm'   => $s->end_time_ampm,
            'max_per_day'     => $s->max_per_day ?? 10,
            'slot_duration'   => $s->slot_duration ?? 30,
        ]);
    }

    /* -----------------------------------------
     * AJAX: GET DOCTORS BY DEPARTMENT
     * ----------------------------------------- */
    public function doctorsByDepartment($id)
    {
        $doctors = Doctor::with('user')
            ->where('department_id', $id)
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($doctor) {
                return [
                    'id'   => $doctor->id,
                    'name' => optional($doctor->user)->name,
                ];
            });

        return response()->json($doctors);
    }
}
