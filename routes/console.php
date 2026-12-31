<?php

use App\Console\Commands\RestoreDeletedCatalogue;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command(RestoreDeletedCatalogue::class)
    ->dailyAt('00:00')
    ->timezone('Europe/London')
    ->when(fn (): bool => RestoreDeletedCatalogue::restorationAllowed());
