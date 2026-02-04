<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Appointment;
use App\Models\SmsLog;
use App\Services\SmsService;
use Carbon\Carbon;

class SendAppointmentReminders24h extends Command
{
    protected $signature = 'sms:remind-24h';
    protected $description = 'Send SMS reminders ~24 hours before approved appointments';

    public function handle(SmsService $smsService): int
    {
        $now = Carbon::now('Asia/Manila');

        // Window: appointments happening between 24h and 24h+10m from now
        // (scheduler will run every 10 minutes)
        $from = $now->copy()->addHours(24);
        $to   = $now->copy()->addHours(24)->addMinutes(10);

        // Build datetime from appointment_date + appointment_time
        $appointments = Appointment::query()
            ->with(['patient.user', 'doctor.user'])
            ->where('status', 'approved')
            ->whereNotNull('appointment_date')
            ->whereNotNull('appointment_time')
            ->get()
            ->filter(function ($a) use ($from, $to) {
                $dt = Carbon::parse($a->appointment_date . ' ' . substr((string)$a->appointment_time, 0, 5), 'Asia/Manila');
                return $dt->betweenIncluded($from, $to);
            });

        $sentCount = 0;

        foreach ($appointments as $appointment) {
            $patientUser = optional($appointment->patient)->user;
            if (!$patientUser || !$patientUser->phone_number) {
                continue;
            }

            $type = 'reminder_24h';

            // Prevent duplicate "sent" reminders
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
            $time = date('g:i A', strtotime($appointment->appointment_time));

            $message = "EBMC Reminder: You have an appointment with Dr. {$doctorName} on {$date} at {$time}. Please arrive early.";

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

        $this->info("24h reminders sent: {$sentCount}");

        return self::SUCCESS;
    }
}
