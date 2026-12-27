<?php

namespace App\Http\Middleware;

use App\Support\Langue;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class DetectUserLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // L'espace d'administration d'Idrisse reste en français.
        if ($request->is('admin') || $request->is('admin/*')) {
            App::setLocale(Langue::DEFAUT);
            Carbon::setLocale(Langue::DEFAUT);

            return $next($request);
        }

        $queryLang = $request->query('lang');
        $localeForcee = null;

        if (is_string($queryLang)) {
            $propre = strtolower(trim($queryLang));

            if ($propre === 'auto') {
                if ($request->hasSession()) {
                    $request->session()->forget(Langue::SESSION_KEY);
                }
                Cookie::queue(Cookie::forget(Langue::COOKIE_NAME));
            } elseif (($normalisee = Langue::normaliser($propre)) !== null) {
                $localeForcee = $normalisee;
                if ($request->hasSession()) {
                    $request->session()->put(Langue::SESSION_KEY, $normalisee);
                }
                Cookie::queue(cookie(
                    Langue::COOKIE_NAME,
                    $normalisee,
                    60 * 24 * 365,
                    '/',
                    null,
                    (bool) config('session.secure'),
                    true,
                    false,
                    'lax'
                ));
            }
        }

        $locale = $localeForcee ?? Langue::resoudre($request);

        App::setLocale($locale);
        Carbon::setLocale($locale);

        $response = $next($request);

        $contentType = (string) $response->headers->get('Content-Type', '');
        if ($contentType === '' || str_contains($contentType, 'text/html')) {
            $response->headers->set('Vary', 'Accept-Language, Cookie', false);
            $response->headers->set('Content-Language', $locale);
        }

        return $response;
    }
}
