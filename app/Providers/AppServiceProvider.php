<?php

namespace App\Providers;

use Carbon\Carbon;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\URL;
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
        app()->setLocale('id');
        Carbon::setLocale('id');
        CreateRecord::disableCreateAnother();

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
