<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Mail details saved by an admin take over from .env at runtime. A
        // missing settings table (fresh install, migrations) must not stop boot.
        try {
            Setting::applyMailConfig();
        } catch (\Throwable) {
            //
        }

        // Which private channels the bell should join for the signed-in person.
        View::composer('layouts.dashboard', function ($view) {
            $user = Auth::user();

            if (! $user) {
                $view->with('kbRealtimeChannels', []);

                return;
            }

            $channels = ['App.Models.User.'.$user->id];

            if ($user->isAdmin()) {
                $channels[] = 'admins';

                foreach ($user->adminPermissions() as $permission) {
                    $channels[] = 'admin.permission.'.$permission;
                }
            }

            $view->with('kbRealtimeChannels', array_values(array_unique($channels)));
        });
    }
}
