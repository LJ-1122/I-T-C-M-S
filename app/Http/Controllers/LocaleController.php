<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocaleController extends Controller
{
    /**
     * Persist the user's preferred application locale.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $supported = config('app.supported_locales', ['en', 'ar']);

        $validated = $request->validate([
            'locale' => ['required', 'string', Rule::in(is_array($supported) ? $supported : ['en', 'ar'])],
        ]);

        $locale = $validated['locale'];

        if ($request->hasSession()) {
            $request->session()->put('locale', $locale);
        }

        return back()->withCookie(
            cookie(
                name: 'locale',
                value: $locale,
                minutes: 60 * 24 * 365,
                sameSite: 'lax',
            ),
        );
    }
}
