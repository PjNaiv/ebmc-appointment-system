<?php

namespace App\Services;

use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class DoctorService
{
    public function dashboard()
    {
        $doctor = Auth::user()->doctor;

        // All appointments for this doctor
        $appointments = Appointment::where('doctor_id', $doctor->id)->get();

        // Today variables
        $today = now()->toDateString();

        return [

            'doctor' => $doctor,

            'totalAppointments' => $appointments->count(),

            'pendingAppointments' => $appointments->where('status', 'pending')->count(),

            'todayAppointments' => Appointment::where('doctor_id', $doctor->id)
                                            ->where('appointment_date', $today)
                                            ->count(),

            'cancelledAppointments' => $appointments->where('status', 'cancelled')->count(),

            // Appointment status counts
            'approvedAppointments' => $appointments->where('status', 'approved')->count(),
            'completedAppointments' => $appointments->where('status', 'completed')->count(),

            // Weekly chart data (last 7 days)
            'weeklyData' => $this->getWeeklyData($doctor->id),

            // Next upcoming appointment
            'nextAppointment' => Appointment::where('doctor_id', $doctor->id)
                                            ->where('appointment_date', '>=', $today)
                                            ->orderBy('appointment_date')
                                            ->orderBy('appointment_time')
                                            ->first(),

            // Today appointment list
            'todayList' => Appointment::where('doctor_id', $doctor->id)
                                      ->where('appointment_date', $today)
                                      ->orderBy('appointment_time')
                                      ->get(),
        ];
    }

    private function getWeeklyData($doctorId)
    {
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $count = Appointment::where('doctor_id', $doctorId)
                                ->where('appointment_date', $date)
                                ->count();
            $days[$date] = $count;
        }
        return $days;
    }
}
