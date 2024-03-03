<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Auth;

use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        // dd(Auth::user()->is_admin)
        if (Auth::user() &&  Auth::user()->is_admin == 0) {
            return $next($request);
       }
       return redirect('app')->with('error','You have not admin access');

    }
}
