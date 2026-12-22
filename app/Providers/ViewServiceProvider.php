<?php

namespace App\Providers;

use App\View\Composers\SidebarComposer;
use App\View\Composers\TopbarNotificationComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Composer untuk sidebar & topbar notification center
        View::composer('components.sidebar', SidebarComposer::class);
        View::composer('layouts.app', TopbarNotificationComposer::class);
    }
}