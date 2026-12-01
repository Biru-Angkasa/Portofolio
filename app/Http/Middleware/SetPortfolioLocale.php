<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetPortfolioLocale
{
    /**
     * Set the application locale for public portfolio routes without sessions or cookies.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string $locale = 'id'): Response
    {
        $resolved = in_array($locale, ['id', 'en'], true) ? $locale : 'id';
        $request->attributes->set('portfolio_locale', $resolved);
        app()->setLocale($resolved);

        return $next($request);
    }
}
