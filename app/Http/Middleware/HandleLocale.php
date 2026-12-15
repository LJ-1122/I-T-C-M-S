<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class HandleLocale
{
    /**
     * Handle an incoming request and synchronize Laravel's active locale.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->resolveLocale($request);

        App::setLocale($locale);

        View::share('locale', $locale);
        View::share('dir', $locale === 'ar' ? 'rtl' : 'ltr');

        return $next($request);
    }

    private function resolveLocale(Request $request): string
    {
        $supported = config('app.supported_locales', ['en', 'ar']);
        $fallback = config('app.locale', 'en');

        if (! is_array($supported) || $supported === []) {
            $supported = ['en', 'ar'];
        }

        if (! in_array($fallback, $supported, true)) {
            $fallback = 'en';
        }

        $candidates = [];

        if ($request->hasSession()) {
            $candidates[] = $request->session()->get('locale');
        }

        $candidates[] = $request->cookie('locale');

        foreach ($candidates as $candidate) {
            if (is_string($candidate) && in_array($candidate, $supported, true)) {
                return $candidate;
            }
        }

        return $fallback;
    }
}
