<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DoctorSchedule extends Model
{
    protected $fillable = [
        'doctor_id',
        'days',
        'start_time',
        'end_time',
        'slot_duration',
        'max_per_day',
    ];

    protected $appends = [
        'days_array',
        'start_time_ampm',
        'end_time_ampm',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }


    /*
    |--------------------------------------------------------------------------
    | NORMALIZED DAYS ARRAY
    |--------------------------------------------------------------------------
    */
    public function getDaysArrayAttribute()
    {
        if (!$this->days) return [];

        return collect(explode(',', $this->days))
            ->map(fn($day) => strtolower(trim($day)))
            ->toArray();
    }


    /*
    |--------------------------------------------------------------------------
    | FORMAT start_time AND end_time FOR FRONTEND (H:i instead of H:i:s)
    |--------------------------------------------------------------------------
    */
    public function getStartTimeAttribute($value)
    {
        if (!$value) return null;
        return Carbon::parse($value)->format('H:i');   // 08:00:00 → 08:00
    }

    public function getEndTimeAttribute($value)
    {
        if (!$value) return null;
        return Carbon::parse($value)->format('H:i');   // 17:00:00 → 17:00
    }


    /*
    |--------------------------------------------------------------------------
    | AM/PM VERSIONS (for UI display)
    |--------------------------------------------------------------------------
    */
    public function getStartTimeAmpmAttribute()
    {
        if (!$this->attributes['start_time']) return null;

        return Carbon::parse($this->attributes['start_time'])->format('g:i A');
    }

    public function getEndTimeAmpmAttribute()
    {
        if (!$this->attributes['end_time']) return null;

        return Carbon::parse($this->attributes['end_time'])->format('g:i A');
    }


    /*
    |--------------------------------------------------------------------------
    | MUTATORS — Always save clean H:i format
    |--------------------------------------------------------------------------
    */
    public function setStartTimeAttribute($value)
    {
        $this->attributes['start_time'] = Carbon::parse($value)->format('H:i');
    }

    public function setEndTimeAttribute($value)
    {
        $this->attributes['end_time'] = Carbon::parse($value)->format('H:i');
    }
}
