<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = config('localization.supported');
        $locale = $request->route('locale')
            ?? $request->session()->get('locale', config('app.locale'));

        if (! is_string($locale) || ! array_key_exists($locale, $supportedLocales)) {
            $locale = config('app.locale');
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
