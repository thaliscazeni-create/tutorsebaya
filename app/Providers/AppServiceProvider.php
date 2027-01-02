<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $timezone = config('tutorsebaya.timezone');
        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);
        Carbon::setLocale('id');

        Paginator::useBootstrapFive();
    }
}
