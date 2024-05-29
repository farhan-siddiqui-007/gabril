<?php

namespace App\Http\Middleware;

use Closure;
use App;
use Session;
use Illuminate\Support\Facades\Log;
class GoogleTranslate
{
    /**
        * Handle an incoming request.
        *
        * @param  \Illuminate\Http\Request  $request
        * @param  \Closure  $next
        * @return mixed
        */
    public function handle($request, Closure $next)
    {


        // Inside your handle method
        Log::info('GoogleTranslate middleware is being executed');
        App::setLocale("en");
        Log::info('Locale has been set to "en"');

        return $next($request);


    }
}
