<?php

namespace App\Providers;

use App\Models\Achievement;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Gallery;
use App\Models\Media;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\Program;
use App\Models\SchoolProfile;
use App\Policies\ContentPolicy;
use App\Policies\MediaPolicy;
use App\Policies\MenuItemPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        $this->configureRateLimiting();
        $this->configurePolicies();
        $this->configureAuditListeners();
        $this->configureUrls();
        $this->sharePublicViewData();
    }

    /**
     * Share school identity and public navigation with every public view
     * (PRD §6.2, §6.3, §5.3) so header/footer partials always render the
     * current data even when controllers omit them.
     */
    private function sharePublicViewData(): void
    {
        View::composer('layouts.public', function (\Illuminate\View\View $view) {
            $view->with('school', SchoolProfile::current())
                ->with('navigation', MenuItem::query()
                    ->visible()
                    ->topLevel()
                    ->orderBy('position')
                    ->with('children')
                    ->get());
        });
    }

    /**
     * Separate rate limits for login, MFA, password reset, and the public
     * contact form (PRD §12.1, §12.2).
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('admin-login', fn (Request $request) => Limit::perMinute(5)
            ->by('admin-login|'.$request->ip()));

        RateLimiter::for('admin-mfa', fn (Request $request) => Limit::perMinute(10)
            ->by('admin-mfa|'.$request->ip()));

        RateLimiter::for('password-reset', fn (Request $request) => Limit::perMinute(3)
            ->by('password-reset|'.$request->ip()));

        RateLimiter::for('public-contact', fn (Request $request) => Limit::perMinute(3)
            ->by('public-contact|'.$request->ip()));
    }

    /**
     * Server-side authorization for content and media (PRD §4.3, §12.3).
     * Policies are enforced in controllers and routes; hiding a button in
     * the interface is never sufficient.
     */
    private function configurePolicies(): void
    {
        foreach ([Activity::class, Post::class, Announcement::class, Achievement::class, Program::class, Page::class, Gallery::class] as $class) {
            Gate::policy($class, ContentPolicy::class);
        }

        Gate::policy(Media::class, MediaPolicy::class);
        Gate::policy(MenuItem::class, MenuItemPolicy::class);
    }

    /**
     * Audit trail for authentication events (PRD §12.3). The LogLogin,
     * LogFailedLogin, and LogLogout listeners are auto-discovered by
     * Laravel's event discovery — no manual registration needed.
     */
    private function configureAuditListeners(): void
    {
        //
    }

    /**
     * HTTPS for both domains in production; all HTTP requests redirect
     * (PRD §12.2).
     */
    private function configureUrls(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
