<?php

namespace App\Http\Middleware;

use Illuminate\Http\Response;

use Closure;
use Auth;

class Member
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
        if ( Auth::check() && Auth::user()->group_id!=99 && Auth::user()->confirmed==1 )
        {
            return $next($request);
        }

        return new Response(view('errors.confirmation'));
    }
}
