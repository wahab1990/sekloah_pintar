<?php

namespace App\Providers;

use App\Models\Yayasan;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Transaction;
use App\Observers\TransactionObserver;
use App\Models\Pembayaran;
use App\Observers\PembayaranObserver;
use App\Models\GajiPegawai;
use App\Observers\GajiPegawaiObserver;
use App\Models\KasbonPegawai;
use App\Observers\KasbonObserver;
use App\Models\Deposit;
use App\Observers\DepositObserver;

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
        // Sharing Yayasan ke semua view
        View::composer('*', function ($view) {
            $view->with('yayasan', Yayasan::first());
        });

        // === Auto Observe Semua Model Kecuali Tertentu === //
        $ignore = [
            \App\Models\AuditLog::class,
            // \App\Models\FailedJob::class,
            // \App\Models\PersonalAccessToken::class,
        ];

        foreach (glob(app_path('Models/*.php')) as $modelFile) {
            $modelClass = 'App\\Models\\' . basename($modelFile, '.php');

            if (in_array($modelClass, $ignore)) {
                continue;
            }

            if (class_exists($modelClass)) {
                $modelClass::observe(\App\Observers\AuditObserver::class);
            }
        }

        // Optional: Observers keuangan spesifik tetap jalan
        \App\Models\Pembayaran::observe(\App\Observers\PembayaranObserver::class);
        \App\Models\GajiPegawai::observe(\App\Observers\GajiPegawaiObserver::class);
        \App\Models\KasbonPegawai::observe(\App\Observers\KasbonObserver::class);
        \App\Models\Deposit::observe(\App\Observers\DepositObserver::class);
        \App\Models\Transaction::observe(\App\Observers\TransactionObserver::class);
    }
}
