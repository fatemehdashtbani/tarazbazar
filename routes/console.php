<?php

use App\Jobs\DowngradeExpiredProStores;
use App\Jobs\WarnExpiringProSubscriptions;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(WarnExpiringProSubscriptions::class)->daily();
Schedule::job(DowngradeExpiredProStores::class)->daily();
