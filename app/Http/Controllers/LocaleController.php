<?php

namespace App\Http\Controllers;

use App\Support\Langue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale): RedirectResponse
    {
        return $this->appliquer($request, $locale);
    }

    public function update(Request $request): RedirectResponse
    {
        $locale = (string) $request->input('locale', 'auto');

        return $this->appliquer($request, $locale);
    }

    private function appliquer(Request $request, string $locale): RedirectResponse
    {
        $propre = strtolower(trim($locale));

        if ($propre === 'auto') {
            $request->session()->forget(Langue::SESSION_KEY);
            Cookie::queue(Cookie::forget(Langue::COOKIE_NAME));

            return $this->redirigerProprement($request);
        }

        $normalisee = Langue::normaliser($propre);
        abort_if($normalisee === null, 404);

        $request->session()->put(Langue::SESSION_KEY, $normalisee);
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

        return $this->redirigerProprement($request);
    }

    private function redirigerProprement(Request $request): RedirectResponse
    {
        $cible = $request->input('redirect');

        if (is_string($cible) && str_starts_with($cible, '/') && ! str_starts_with($cible, '//')) {
            return redirect()->to($cible);
        }

        $referer = (string) $request->headers->get('referer', '');
        if ($referer !== '') {
            $refererHost = parse_url($referer, PHP_URL_HOST);
            if ($refererHost === $request->getHost()) {
                $path = parse_url($referer, PHP_URL_PATH) ?: '/';
                $query = parse_url($referer, PHP_URL_QUERY);

                if (is_string($query) && $query !== '') {
                    parse_str($query, $params);
                    unset($params['lang']);
                    $cleanQuery = http_build_query($params);

                    return redirect()->to($cleanQuery !== '' ? $path.'?'.$cleanQuery : $path);
                }

                return redirect()->to($path);
            }
        }

        return redirect()->route('home');
    }
}
