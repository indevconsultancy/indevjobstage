<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Auth;
class Admin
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
        if (Auth::user()) {
     
            if(Auth::user()->user_type) {
                if (Auth::check() && Auth::user()->user_type == 'admin')
                {
                    return $next($request);
                }
				if (Auth::check() && Auth::user()->user_type == 'jobseeker')
                {
                    return $next($request);
                }
            } else {
                return redirect()->route('dashboard');
            }
                
                Auth::logout();
                return redirect('/');
            }  else {
                return redirect('/');
            }
    }
}
