<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use PragmaRX\Google2FALaravel\Support\Authenticator;


class Check2fa
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (!$request->user()->google2fa_enable) {
            return $next($request);
        }

        
        $authenticator = app(Authenticator::class)->boot($request);
        return $authenticator->makeRequestOneTimePasswordResponse();

        if ($authenticator->isAuthenticated()) {
        
            return $next($request);
        }




    }
}
