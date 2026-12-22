<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use App\Services\ThemeService;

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
        if (str_contains(config('app.url'), 'https://') || app()->environment('production')) {
            URL::forceScheme('https');
        }

        $this->app->singleton(ThemeService::class);

        View::composer(['layout', 'home'], function ($view) {
            $themeService = app(ThemeService::class);
            $view->with([
                'activeTheme' => $themeService->active(),
                'themeCssVariables' => $themeService->cssVariables(),
                'pageSections' => $themeService->sections(),
            ]);
        });
    }
}
