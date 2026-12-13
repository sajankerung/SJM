<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get the selected language from the session
        $locale = $request->session()->get(
            'locale',
            config('app.locale')
        );

        // Apply the selected language
        App::setLocale($locale);

        return $next($request);
    }
}
