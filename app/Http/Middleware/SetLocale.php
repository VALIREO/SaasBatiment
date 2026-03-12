<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    protected array $supported = ['fr', 'en'];

    public function handle(Request $request, Closure $next)
    {
        // 1. From query param: ?lang=fr
        $locale = $request->query('lang');

        // 2. From session
        if (!$locale) {
            $locale = session('locale');
        }

        // 3. From Accept-Language header (browser default)
        if (!$locale) {
            $preferred = $request->getPreferredLanguage($this->supported);
            $locale = $preferred ?? config('app.locale', 'fr');
        }

        // Only set if supported
        if (in_array($locale, $this->supported)) {
            App::setLocale($locale);
            session(['locale' => $locale]);
        }

        return $next($request);
    }
}
