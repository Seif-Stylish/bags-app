<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if(Auth::check())
        {
            // user is authenticated

            if(Auth::user()->isUser == 0)
            {
                // is admin
                return $next($request);
            }
            else
            {
                // is user
                return redirect()->route("allBags");
            }

        }

        else
        {
            // user is not authenticated
            return redirect()->route("login");
        }
        
    }
}
