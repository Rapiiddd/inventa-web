<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        //
        // 2. Paksa HTTPS jika diakses melalui tunnel/SSL
        if (request()->header('x-forwarded-proto') === 'https' || (config('app.env') !== 'local' && config('app.env') !== 'testing')) {
            URL::forceScheme('https');
        }
    }
}
