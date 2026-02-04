<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AppointmentStatusUpdated extends Notification
{
    use Queueable;

    protected $appointment;
    protected $oldStatus;
    protected $newStatus;

    public function __construct(Appointment $appointment, $oldStatus, $newStatus)
    {
        $this->appointment = $appointment;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'appointment_id' => $this->appointment->id,
            'message' => "Your appointment on " .
                $this->appointment->appointment_date->format('F d') .
                " has been updated from {$this->oldStatus} to {$this->newStatus}.",
            'status' => $this->newStatus
        ];
    }
}
