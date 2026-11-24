<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\JobPost;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Auto-expire published job posts whose expires_at has passed.
 * Runs daily at midnight. Register in Kernel or use Schedule facade (Laravel 11+).
 */
Schedule::command('jobs:expire')->daily()->withoutOverlapping();

