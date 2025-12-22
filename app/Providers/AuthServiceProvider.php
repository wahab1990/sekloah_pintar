<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\Pelanggaran;
use App\Models\Nilai;
use App\Observers\AuditObserver;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
         \App\Models\User::class => \App\Policies\UserPolicy::class,
         \App\Models\SiswaPpdb::class => \App\Policies\SiswaPpdbPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        User::observe(AuditObserver::class);
    Siswa::observe(AuditObserver::class);
    Guru::observe(AuditObserver::class);
    Pembayaran::observe(AuditObserver::class);
    Tagihan::observe(AuditObserver::class);
    Pelanggaran::observe(AuditObserver::class);
    }
}
