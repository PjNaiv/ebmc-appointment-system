<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule; // ✅ ADD THIS

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ✅ 24-hour appointment reminder (runs every 10 minutes)
Schedule::command('sms:remind-24h')
    ->everyTenMinutes()
    ->timezone('Asia/Manila')
    ->withoutOverlapping();

// ✅ Same-day morning reminder (7:00 AM daily)
Schedule::command('sms:remind-morning')
    ->dailyAt('07:00')
    ->timezone('Asia/Manila')
    ->withoutOverlapping();
