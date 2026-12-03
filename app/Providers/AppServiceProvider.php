<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (!class_exists('QrCode')) {
            if (class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class)) {
                class_alias(\SimpleSoftwareIO\QrCode\Facades\QrCode::class, 'QrCode');
            }
        }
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

        // View Composer untuk header notifikasi Admin UKM
        View::composer('admin_ukm.*', function ($view) {
            if (Auth::check()) {
                $adminId = Auth::id();
                $unreadNotifCount = DB::table('notifikasi')
                    ->where('pengguna_id', $adminId)
                    ->where('dibaca', false)
                    ->count();

                $notifikasiList = DB::table('notifikasi')
                    ->where('pengguna_id', $adminId)
                    ->orderBy('created_at', 'desc')
                    ->orderBy('id', 'desc')
                    ->limit(5)
                    ->get();

                $view->with([
                    'unreadNotifCount' => $unreadNotifCount,
                    'notifikasiList'   => $notifikasiList,
                ]);
            } else {
                $view->with([
                    'unreadNotifCount' => 0,
                    'notifikasiList'   => collect([]),
                ]);
            }
        });
    }
}
