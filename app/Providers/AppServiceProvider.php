<?php

namespace App\Providers;

use App\Repositories\BrandRepository;
use App\Repositories\LensRepository;
use App\Repositories\RentRepository;
use App\Repositories\UnitRepository;
use App\Repositories\CameraRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\Interfaces\BrandRepositoryInterface;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\ResetPassword;
use App\Repositories\Interfaces\LensRepositoryInterface;
use App\Repositories\Interfaces\RentRepositoryInterface;
use App\Repositories\Interfaces\UnitRepositoryInterface;
use App\Repositories\Interfaces\CameraRepositoryInterface;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Filament\Facades\Filament;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UnitRepositoryInterface::class, UnitRepository::class);
        $this->app->bind(RentRepositoryInterface::class, RentRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(BrandRepositoryInterface::class, BrandRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return config('app.frontend_url')."/password-reset/$token?email={$notifiable->getEmailForPasswordReset()}";
        });

        FilamentAsset::register([
            Css::make('custom-css', __DIR__.'/../../resources/css/app.css')
        ]);
    }
}