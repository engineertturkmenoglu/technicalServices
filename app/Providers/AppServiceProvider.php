<?php

namespace App\Providers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Admin her şeyi yapabilir
        Gate::before(function (User $user, string $ability) {
            if ($user->isAdmin()) {
                return true;
            }
        });

        // Kullanıcı yönetimi sadece admin
        Gate::define('manage-users', function (User $user) {
            return $user->isAdmin();
        });

        // Depo işlemleri
        Gate::define('manage-stock', function (User $user) {
            return $user->hasAnyRole([Role::ADMIN, Role::WAREHOUSE, Role::OPS_MANAGER]);
        });
    }
}
