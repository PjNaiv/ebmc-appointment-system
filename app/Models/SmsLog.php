<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'type',
        'phone_number',
        'message',
        'status',
        'api_result',
        'error_message',
        'attempts',
        'provider_message_id',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
