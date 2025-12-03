<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\SmsLog;
use App\Services\SmsService;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display all appointments with optional status filtering.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Appointment::with([
                'patient.user',
                'doctor.user',
                'doctor.department',
            ])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        $appointments = $query->get();

        return view('admin.appointments.index', compact('appointments', 'status'));
    }


    /**
     * Update appointment status and send SMS notifications.
     */
    public function update(Request $request, Appointment $appointment, SmsService $smsService)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,cancelled,completed',
        ]);

        $oldStatus = $appointment->status;

        // Update status
        $appointment->update([
            'status' => $request->status
        ]);

        /*
        |--------------------------------------------------------------------------
        | SEND SMS TO PATIENT IF PHONE NUMBER IS AVAILABLE
        |--------------------------------------------------------------------------
        */
        $patientUser = optional($appointment->patient)->user;

        if ($patientUser && $patientUser->phone_number) {

            // Doctor name (safe)
            $doctorName = optional(optional($appointment->doctor)->user)->name ?? 'your doctor';

            // Date formatted safely
            $date = optional($appointment->appointment_date)->format('F d, Y');

            // Time formatted as AM/PM
            $time = $appointment->appointment_time
                ? date('g:i A', strtotime($appointment->appointment_time))
                : null;

            /*
            |--------------------------------------------------------------------------
            | CUSTOM SMS MESSAGES BASED ON STATUS
            |--------------------------------------------------------------------------
            */
            switch ($request->status) {

                case 'approved':
                    $message = "EBMC: Your appointment with Dr. {$doctorName} on {$date} at {$time} has been APPROVED. Please arrive 15 minutes early.";
                    break;

                case 'cancelled':
                    $message = "EBMC: Your appointment with Dr. {$doctorName} on {$date} has been CANCELLED. You may rebook anytime.";
                    break;

                case 'completed':
                    $message = "EBMC: Your appointment with Dr. {$doctorName} has been marked as COMPLETED. Thank you for visiting EBMC.";
                    break;

                default:
                    $message = "EBMC: Your appointment status has been updated.";
                    break;
            }

            // Log SMS to database
            $log = SmsLog::create([
                'appointment_id' => $appointment->id,
                'phone_number'   => $patientUser->phone_number,
                'message'        => $message,
                'status'         => 'pending',
            ]);

            // Send SMS (SmsService will update the log result)
            $smsService->send($patientUser->phone_number, $message, $log);
        }

        return redirect()
            ->route('admin.appointments.index')
            ->with('success', "Appointment updated from {$oldStatus} to {$appointment->status}.");
    }
}
