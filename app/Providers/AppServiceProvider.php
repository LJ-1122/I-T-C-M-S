<?php

namespace App\Providers;

use App\Tenancy\CurrentTenant;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // One instance per request or queued job, so a company set with run()
        // never carries over to the next one.
        $this->app->scoped(CurrentTenant::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureRouteIds();
    }

    /**
     * An id in an address that is not a number, or is too big for the database,
     * is not found. Without this, PostgreSQL refuses the query with an error.
     */
    private function configureRouteIds(): void
    {
        foreach (['invitation', 'job_type', 'photo', 'staff', 'team', 'tenant', 'work_order'] as $parameter) {
            Route::pattern($parameter, '[0-9]{1,18}');
        }
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        // Length and a check against leaked passwords, without rules such as
        // "one symbol", which lead to weaker passwords (NIST SP 800-63B).
        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(15)->uncompromised()
            : null,
        );
    }
}
