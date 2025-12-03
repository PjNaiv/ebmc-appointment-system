<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'specialization',
        'schedule_info',
    ];
    protected $casts = [
    'days' => 'string',
    'start_time' => 'datetime:H:i',
    'end_time' => 'datetime:H:i',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    public function schedule()
    {
    return $this->hasOne(DoctorSchedule::class);
    }

}
