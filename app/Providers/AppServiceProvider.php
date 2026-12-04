<?php

namespace App\Providers;

use App\Models\Contact;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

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
        Paginator::useBootstrapFive();
        Carbon::setLocale(config('app.locale', 'id'));

        View::composer('components.layouts.app', function ($view): void {
            $contact = null;

            try {
                $contact = Cache::remember(
                    'contact.info',
                    now()->addHours(6),
                    fn () => Contact::query()->first()
                );
            } catch (Throwable) {
                $contact = null;
            }

            $view->with('footerContact', $contact);
        });
    }
}
