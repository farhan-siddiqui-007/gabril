<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
class SetLocale
{
    public function handle($request, Closure $next)
    {
        $locale = $this->parseAcceptLanguageHeader($request->header('Accept-Language'));

        if ($locale) {
            App::setLocale($locale);
        }

        return $next($request);
    }

    private function parseAcceptLanguageHeader($header)
    {
        if (empty($header)) {
            return null;
        }

        $languages = explode(',', $header);
        return substr($languages[0], 0, 2); // Extract the first language code
    }
}
