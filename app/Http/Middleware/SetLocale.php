<?php

namespace App\Http\Middleware;

use App\Constants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;
use Closure;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $code = Cookie::get('my_lang') ?? Constants::DEFAULT_LANGUAGE;
        App::setLocale($code);

        return $next($request);
    }

}
