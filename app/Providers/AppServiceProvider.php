<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        $this->configureTrustedProxies();
        $this->configureRateLimiting();
    }

    /**
     * Empty by default, which believes only the socket peer. Behind a load
     * balancer or Cloudflare, TRUSTED_PROXIES must name it — otherwise every
     * visitor arrives as the proxy's IP and they all share one rate limit
     * bucket. Trusting a proxy that isn't there is the worse mistake: it lets
     * anyone forge X-Forwarded-For and walk straight past those limits.
     */
    private function configureTrustedProxies(): void
    {
        $proxies = config('app.trusted_proxies');

        if (filled($proxies)) {
            TrustProxies::at($proxies);
        }
    }

    /**
     * Laravel 11+ ships no throttling on the API group by default, so the
     * public endpoints define their own here.
     */
    private function configureRateLimiting(): void
    {
        // Read-only endpoints. Generous enough that a shared office or campus
        // IP never trips it, tight enough to stop a scraper hammering the API.
        RateLimiter::for('api', fn (Request $request): Limit => Limit::perMinute(120)
            ->by($request->ip() ?? 'unknown'));

        // Writing a message is a human act: a handful a minute is already far
        // more than anyone genuinely needs.
        RateLimiter::for('contact', fn (Request $request): array => [
            Limit::perMinute(5)->by($request->ip() ?? 'unknown'),
            Limit::perDay(20)->by($request->ip() ?? 'unknown'),
        ]);
    }
}
