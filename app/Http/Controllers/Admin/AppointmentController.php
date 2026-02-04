<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\SmsLog;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use App\Notifications\AppointmentStatusUpdated;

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
     * Update appointment status and trigger SMS + notifications.
     */
    public function update(Request $request, Appointment $appointment, SmsService $smsService)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,cancelled,completed',
        ]);

        $oldStatus = (string) $appointment->status;
        $newStatus = (string) $request->status;

        // Guard: do nothing if no change
        if ($oldStatus === $newStatus) {
            return redirect()
                ->route('admin.appointments.index')
                ->with('success', 'No changes made.');
        }

        // Update appointment status with MySQL duplicate-key protection
        try {
            $appointment->update([
                'status' => $newStatus,
            ]);
        } catch (QueryException $e) {
            if ((int)($e->errorInfo[1] ?? 0) === 1062) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'status' => "Cannot change status to {$newStatus}: this doctor/time slot already has an active appointment.",
                    ]);
            }
            throw $e;
        }

        /*
        |--------------------------------------------------------------------------
        | 1) SYSTEM NOTIFICATION (database)
        |--------------------------------------------------------------------------
        */
        $patientUser = optional($appointment->patient)->user;

        if ($patientUser) {
            $patientUser->notify(
                new AppointmentStatusUpdated($appointment, $oldStatus, $newStatus)
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 2) SMS NOTIFICATION (Semaphore)
        |--------------------------------------------------------------------------
        */
        if ($patientUser && $patientUser->phone_number) {

            $doctorName = optional(optional($appointment->doctor)->user)->name ?? 'your doctor';

            $date = $appointment->appointment_date
                ? (method_exists($appointment->appointment_date, 'format')
                    ? $appointment->appointment_date->format('F d, Y')
                    : date('F d, Y', strtotime($appointment->appointment_date)))
                : '';

            $time = $appointment->appointment_time
                ? date('g:i A', strtotime($appointment->appointment_time))
                : '';

            switch ($newStatus) {
                case 'approved':
                    $message = "EBMC: Your appointment with Dr. {$doctorName} on {$date} at {$time} has been APPROVED.";
                    break;

                case 'cancelled':
                    $message = "EBMC: Your appointment with Dr. {$doctorName} on {$date} has been CANCELLED.";
                    break;

                case 'completed':
                    $message = "EBMC: Your appointment with Dr. {$doctorName} has been marked COMPLETED. Thank you for visiting EBMC.";
                    break;

                default:
                    $message = "EBMC: Your appointment status has been updated to {$newStatus}.";
                    break;
            }

            // ✅ Step 8: Prevent duplicate SMS by type
            $type = "status_{$newStatus}";

            $alreadySent = SmsLog::query()
                ->where('appointment_id', $appointment->id)
                ->where('type', $type)
                ->where('status', 'sent')
                ->exists();

            if (!$alreadySent) {
                $log = SmsLog::create([
                    'appointment_id' => $appointment->id,
                    'type'           => $type, // ✅ new
                    'phone_number'   => $patientUser->phone_number,
                    'message'        => $message,
                    'status'         => 'pending',
                ]);

                try {
                    $smsService->send($patientUser->phone_number, $message, $log);
                } catch (\Throwable $e) {
                    $log->update([
                        'status'        => 'failed',
                        'error_message' => $e->getMessage(),
                    ]);
                }
            }
        }

        return redirect()
            ->route('admin.appointments.index')
            ->with('success', "Appointment updated from {$oldStatus} to {$newStatus}.");
    }
}
