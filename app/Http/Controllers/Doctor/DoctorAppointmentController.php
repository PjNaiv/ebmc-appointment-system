<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorAppointmentController extends Controller
{
    public function index(Request $request)
    {
        $doctor = Auth::user()->doctor;

        // SAFETY CHECK (prevents crash if doctor record missing)
        if (!$doctor) {
            abort(403, 'Doctor account is not fully configured.');
        }

        // VALIDATE FILTERS
        $request->validate([
            'status' => 'nullable|in:pending,approved,completed,cancelled,declined',
            'search' => 'nullable|string|max:100',
        ]);

        // BASE QUERY (correct relationships: patient → user)
        $query = Appointment::with(['patient.user'])
            ->where('doctor_id', $doctor->id);

        // FILTER BY STATUS
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // PATIENT NAME SEARCH
        if ($request->search) {
            $query->whereHas('patient.user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // HOSPITAL-SMART SORTING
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

        // PAGINATION
        $appointments = $query->paginate(10)->withQueryString();

        return view('doctor.appointments.index', compact('doctor', 'appointments'));
    }
}
