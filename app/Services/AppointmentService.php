<?php

namespace App\Services;

use App\Models\Appointment;
use Carbon\Carbon;

class AppointmentService
{
    public function create($data)
    {
        // Prevent time conflict
        $exists = Appointment::where('doctor_id', $data['doctor_id'])
            ->whereDate('date', $data['date'])
            ->where('time', $data['time'])
            ->exists();

        if ($exists) {
            return ['error' => 'This time slot is already taken.'];
        }

        return Appointment::create($data);
    }

    public function updateStatus($appointmentId, $status)
    {
        $appointment = Appointment::findOrFail($appointmentId);
        $appointment->status = $status;
        $appointment->save();

        return $appointment;
    }
}
