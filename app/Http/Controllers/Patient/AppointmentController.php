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
        // 1) Basic validation
        $request->validate([
            'doctor_id'         => 'required|exists:doctors,id',
            'department_id'     => 'required|exists:departments,id',
            'appointment_date'  => 'required|date',
            'appointment_time'  => 'required|string',
            'reason'            => 'required|string',
        ]);

        $patient = Auth::user()->patient;

        // Safety check: ensure patient exists
        if (!$patient) {
            abort(403, 'No patient record attached to this user.');
        }

        // 2) Prevent double-booking of the same doctor/date/time
        $alreadyBooked = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->whereIn('status', ['pending', 'approved']) // adjust statuses if needed
            ->exists();

        if ($alreadyBooked) {
            return back()
                ->withInput()
                ->withErrors([
                    'appointment_time' => 'This time slot is already booked for the selected doctor.',
                ]);
        }

        // 3) Determine priority (safe age calculation)
        $priority = 'normal';
        $age = null;

        if ($patient->birthdate) {
            // Make sure we have a Carbon instance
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

        // 4) Create appointment
        $appointment = Appointment::create([
            'patient_id'        => $patient->id,
            'doctor_id'         => $request->doctor_id,
            'department_id'     => $request->department_id,
            'appointment_date'  => $request->appointment_date,
            'appointment_time'  => $request->appointment_time,
            'reason'            => $request->reason,
            'priority'          => $priority,
            'status'            => 'pending',
        ]);

        // 5) Send SMS if patient has phone number
        $user = $patient->user;

        if ($user && $user->phone_number) {
            $doctorName = $appointment->doctor->user->name ?? 'your doctor';

            $message = "EBMC: Your appointment request with Dr. {$doctorName} " .
                       "on " . date('F d, Y', strtotime($appointment->appointment_date)) .
                       " at {$appointment->appointment_time} has been submitted and is now pending review.";

            // Log before sending (status = pending)
            $log = SmsLog::create([
                'appointment_id' => $appointment->id,
                'phone_number'   => $user->phone_number,
                'message'        => $message,
                'status'         => 'pending',
            ]);

            // Wrap SMS sending in try/catch so booking doesn't fail if SMS fails
            try {
                $smsService->send($user->phone_number, $message, $log);

                // If your SmsService doesn't update the log internally,
                // you can also update here:
                // $log->update(['status' => 'sent']);
            } catch (\Throwable $e) {
                // Optional: track failure
                $log->update([
                    'status'        => 'failed',
                    'error_message' => $e->getMessage(),
                ]);
            }
        }

        return redirect()
            ->route('patient.appointments.index')
            ->with('success', 'Your appointment request has been submitted.');
    }

    /* -----------------------------------------
     * AJAX: GET DOCTORS BY DEPARTMENT
     * ----------------------------------------- */
    public function doctorsByDepartment($id)
    {
        // Ensure Doctor has a `user()` relationship
        $doctors = Doctor::with('user')
            ->where('department_id', $id)
            ->orderBy(
                // order by user->name using join OR sort collection
                'id', 'asc'
            )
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
