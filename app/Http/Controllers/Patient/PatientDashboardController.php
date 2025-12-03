<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class PatientDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $patient = $user->patient;

        // Safety check (in case a user has no patient profile)
        if (!$patient) {
            abort(403, 'Patient profile not found.');
        }

        // Dashboard Stats
        $total = Appointment::where('patient_id', $patient->id)->count();
        $pending = Appointment::where('patient_id', $patient->id)->where('status', 'pending')->count();
        $approved = Appointment::where('patient_id', $patient->id)->where('status', 'approved')->count();
        $cancelled = Appointment::where('patient_id', $patient->id)->where('status', 'cancelled')->count();

        // Upcoming appointment (closest future appointment)
        $upcoming = Appointment::where('patient_id', $patient->id)
            ->whereDate('appointment_date', '>=', now())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->first();

        return view('patient.dashboard', compact(
            'total',
            'pending',
            'approved',
            'cancelled',
            'upcoming'
        ));
    }
}
