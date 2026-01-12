<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use Laravel\Fortify\Fortify;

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
        Fortify::requestPasswordResetLinkView(function () {
            return app(PasswordResetLinkController::class)->create();
        });
        Fortify::resetPasswordView(function ($request) {
            return app(NewPasswordController::class)->create($request);
        });
    }
}
