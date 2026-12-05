<?php

namespace App\Providers;

use App\Models\Achievement;
use App\Models\ActivityLog;
use App\Models\Beranda;
use App\Models\Contact;
use App\Models\Download;
use App\Models\Event;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\FacilityStat;
use App\Models\Gallery;
use App\Models\GalleryHero;
use App\Models\KkmEvent;
use App\Models\KkmLeader;
use App\Models\KkmNews;
use App\Models\KkmProfile;
use App\Models\KkmTimeline;
use App\Models\Leader;
use App\Models\News;
use App\Models\Profile;
use App\Models\Program;
use App\Models\Teacher;
use App\Models\Timeline;
use App\Models\User;
use App\Policies\ActivityLogPolicy;
use App\Policies\AdminSettingsPolicy;
use App\Policies\EditorialContentPolicy;
use App\Policies\OperationalDataPolicy;
use App\Policies\UserPolicy;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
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

        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(ActivityLog::class, ActivityLogPolicy::class);

        foreach ([News::class, Event::class, Gallery::class, GalleryHero::class, Download::class, KkmNews::class, KkmEvent::class] as $editorialModel) {
            Gate::policy($editorialModel, EditorialContentPolicy::class);
        }

        foreach ([Teacher::class, Leader::class, Facility::class, FacilityStat::class, Program::class, Extracurricular::class, Achievement::class, KkmLeader::class] as $operationalModel) {
            Gate::policy($operationalModel, OperationalDataPolicy::class);
        }

        foreach ([Beranda::class, Profile::class, Timeline::class, Contact::class, KkmProfile::class, KkmTimeline::class] as $settingsModel) {
            Gate::policy($settingsModel, AdminSettingsPolicy::class);
        }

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
