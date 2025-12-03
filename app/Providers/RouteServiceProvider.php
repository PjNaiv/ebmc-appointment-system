<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Where users are redirected after login or registration.
     */
    public const HOME = '/dashboard';

    /**
     * Boot method
     */
    public function boot(): void
    {
        parent::boot();
    }
}
