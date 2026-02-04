<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ตั้งให้รันทุกนาที (เพื่อความแม่นยำ) หรือจะรัน .hourly() ก็ได้
Schedule::command('registration:close-expired')->everyMinute();