<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

// Notifications
use App\Notifications\DoctorNotesAdded;

class DoctorAppointmentController extends Controller
{
    /**
     * Show doctor appointment list + FullCalendar view
     */
    public function index(Request $request)
    {
        $doctor = Auth::user()->doctor;

        // VALIDATE SEARCH FILTERS
        $request->validate([
            'status' => 'nullable|in:pending,approved,completed,cancelled,declined',
            'search' => 'nullable|string|max:100',
        ]);

        // BASE QUERY
        $query = Appointment::with(['patient.user', 'department'])
            ->where('doctor_id', $doctor->id);

        // FILTER BY STATUS
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // SEARCH BY PATIENT NAME
        if ($request->search) {
            $query->whereHas('patient.user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // SMART SORT ORDER
        $query->orderByRaw("
            CASE
                WHEN status = 'pending' THEN 1
                WHEN status = 'approved' THEN 2
                WHEN status = 'completed' THEN 3
                WHEN status = 'cancelled' THEN 4
                WHEN status = 'declined' THEN 5
                ELSE 99
            END ASC
        ")
        ->orderBy('appointment_date', 'asc')
        ->orderBy('appointment_time', 'asc');

        $appointments = $query->paginate(10)->withQueryString();

        return view('doctor.appointments.index', compact('doctor', 'appointments'));
    }



    /**
     * JSON data for FullCalendar (doctor appointments).
     */
    public function calendarData(Request $request)
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            return response()->json([]);
        }

        $appointments = Appointment::with(['patient.user', 'department'])
            ->where('doctor_id', $doctor->id)
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        $events = $appointments->map(function ($a) {

            // Normalize date
            $date = $a->appointment_date instanceof Carbon
                ? $a->appointment_date->format('Y-m-d')
                : Carbon::parse($a->appointment_date)->format('Y-m-d');

            // Normalize time HH:MM:SS
            $timeRaw = (string) $a->appointment_time;
            if (strlen($timeRaw) === 5) {
                $timeRaw .= ':00';
            }
            $time24 = $timeRaw;

            $patientName = $a->patient && $a->patient->user
                ? $a->patient->user->name
                : 'Patient';

            return [
                'id'    => $a->id,
                'title' => $patientName,
                'start' => $date . 'T' . $time24,

                'extendedProps' => [
                    'status'       => $a->status,
                    'reason'       => $a->reason,
                    'patient'      => $patientName,
                    'date_label'   => Carbon::parse($date)->format('F d, Y'),
                    'time_label'   => date('g:i A', strtotime($time24)),
                    'doctor_notes' => $a->doctor_notes,
                ],

                'color' => match ($a->status) {
                    'pending'   => '#facc15',
                    'approved'  => '#22c55e',
                    'completed' => '#3b82f6',
                    'cancelled' => '#ef4444',
                    default     => '#6b7280',
                },
            ];
        });

        return response()->json($events);
    }



    /**
     * Detailed JSON for SweetAlert patient profile popup.
     */
    public function appointmentDetails(Appointment $appointment)
    {
        // ✅ FIX (Option A #4): Ensure doctor can only view their own appointments
        $doctor = Auth::user()->doctor;

        if (!$doctor || $appointment->doctor_id !== $doctor->id) {
            abort(403, 'Unauthorized');
        }

        $appointment->load(['patient.user', 'doctor.user', 'department']);

        $patient = $appointment->patient->user;

        // Normalize appointment date safely
        $dateLabel = $appointment->appointment_date instanceof Carbon
            ? $appointment->appointment_date->format('F d, Y')
            : Carbon::parse($appointment->appointment_date)->format('F d, Y');

        // Normalize time label safely
        $timeRaw = (string) $appointment->appointment_time;
        if (strlen($timeRaw) === 5) {
            $timeRaw .= ':00';
        }
        $timeLabel = date('g:i A', strtotime($timeRaw));

        // Age safe handling
        $age = 'N/A';
        if ($appointment->patient && $appointment->patient->birthdate) {
            $birthdate = $appointment->patient->birthdate instanceof Carbon
                ? $appointment->patient->birthdate
                : Carbon::parse($appointment->patient->birthdate);

            $age = $birthdate->age;
        }

        return response()->json([
            'name'     => $patient->name,
            'email'    => $patient->email,
            'phone'    => $patient->phone_number,

            'age'      => $age,

            'sex'      => $appointment->patient->sex,
            'address'  => $appointment->patient->address ?? 'N/A',

            'appointment_date' => $dateLabel,
            'appointment_time' => $timeLabel,
            'reason'           => $appointment->reason,
            'status'           => ucfirst($appointment->status),
            'department'       => $appointment->department->name ?? 'N/A',

            'priority'         => $appointment->priority ?? 'normal',
            'priority_label'   => ucfirst($appointment->priority ?? 'Normal'),

            'doctor_notes'     => $appointment->doctor_notes,

            'past_appointments' => Appointment::where('patient_id', $appointment->patient_id)->count(),
        ]);
    }



    /**
     * Save Doctor Notes + Notify Patient
     */
    public function saveNotes(Request $request, Appointment $appointment)
    {
        $request->validate([
            'doctor_notes' => 'nullable|string|max:5000',
        ]);

        // Only allow assigned doctor to edit
        if ($appointment->doctor_id !== Auth::user()->doctor->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $appointment->doctor_notes = $request->doctor_notes;
        $appointment->save();

        // 🔔 Notify the patient
        if ($appointment->patient && $appointment->patient->user) {
            $appointment->patient->user->notify(new DoctorNotesAdded($appointment));
        }

        return response()->json(['success' => true]);
    }
}
