<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiLocalizationMiddleware
{
    const ACCEPT_LANG=['en','ar'];
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $lang= $request->header('Accept-Language');
        if(!in_array($lang,self::ACCEPT_LANG)){
            $lang='en';
        }

        app()->setLocale($lang);
        return $next($request);
    }
}
