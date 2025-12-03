<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'department_id',
        'appointment_date',
        'appointment_time',
        'status',
        'reason',
        'is_emergency',
        'priority',
    ];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | CORRECT RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    // Appointment belongs to Patient (NOT User)
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    // Correct: appointment doctor entry
    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}
