<?php

namespace App\Providers;

use App\Models\Activity;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Daftarkan layanan aplikasi apa pun.
     */
    public function register(): void
    {
        //
    }

    /**
     * Boot layanan aplikasi apa pun.
     */
    public function boot(): void
    {
        if (app()->runningInConsole()) {
            return;
        }

        if (!Schema::hasTable('activities')) {
            return;
        }

        Activity::deactivateExpired();
    }
}
