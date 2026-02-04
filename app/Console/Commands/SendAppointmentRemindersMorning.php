<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Appointment;
use App\Models\SmsLog;
use App\Services\SmsService;
use Carbon\Carbon;

class SendAppointmentRemindersMorning extends Command
{
    protected $signature = 'sms:remind-morning';
    protected $description = 'Send same-day morning SMS reminders for today’s approved appointments';

    public function handle(SmsService $smsService): int
    {
        $today = Carbon::now('Asia/Manila')->toDateString();

        $appointments = Appointment::query()
            ->with(['patient.user', 'doctor.user'])
            ->where('status', 'approved')
            ->whereDate('appointment_date', $today)
            ->get();

        $sentCount = 0;

        foreach ($appointments as $appointment) {
            $patientUser = optional($appointment->patient)->user;
            if (!$patientUser || !$patientUser->phone_number) {
                continue;
            }

            $type = 'reminder_morning';

            $alreadySent = SmsLog::query()
                ->where('appointment_id', $appointment->id)
                ->where('type', $type)
                ->where('status', 'sent')
                ->exists();

            if ($alreadySent) {
                continue;
            }

            $doctorName = optional(optional($appointment->doctor)->user)->name ?? 'your doctor';
            $date = Carbon::parse($appointment->appointment_date, 'Asia/Manila')->format('F d, Y');
            $time = $appointment->appointment_time
                ? date('g:i A', strtotime($appointment->appointment_time))
                : '';

            $message = "EBMC Reminder: You have an appointment TODAY with Dr. {$doctorName} on {$date} at {$time}. Please arrive early.";

            $log = SmsLog::create([
                'appointment_id' => $appointment->id,
                'type'           => $type,
                'phone_number'   => $patientUser->phone_number,
                'message'        => $message,
                'status'         => 'pending',
            ]);

            try {
                $smsService->send($patientUser->phone_number, $message, $log);
                $sentCount++;
            } catch (\Throwable $e) {
                $log->update([
                    'status'        => 'failed',
                    'error_message' => $e->getMessage(),
                ]);
            }
        }

        $this->info("Morning reminders sent: {$sentCount}");

        return self::SUCCESS;
    }
}
