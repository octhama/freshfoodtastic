<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale');

        if (!$locale) {
            $locale = config('app.locale');
        }

        if ($locale) {
            app()->setLocale($locale);
            // Also set LC_TIME or similar if needed
            setlocale(LC_TIME, $locale . '.UTF-8');
        }

        return $next($request);
    }
}
