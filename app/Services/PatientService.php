<?php

namespace App\Services;

class PatientService
{
    public function dashboard()
    {
        $patient = auth()->user()->patient;

        return [
            'total'     => $patient->appointments()->count(),
            'pending'   => $patient->appointments()->where('status', 'pending')->count(),
            'approved'  => $patient->appointments()->where('status', 'approved')->count(),
            'cancelled' => $patient->appointments()->where('status', 'cancelled')->count(),
            'upcoming'  => $patient->appointments()
                                    ->whereDate('appointment_date', '>=', now())
                                    ->orderBy('appointment_date')
                                    ->first(),
        ];
    }
}
