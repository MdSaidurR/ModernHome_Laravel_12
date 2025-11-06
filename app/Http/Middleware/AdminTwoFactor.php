<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminTwoFactor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
       $user = Auth::user();

        if ($user && $user->utype === 'Admin') {

            if (config('fortify.guard') === 'web' && $user->two_factor_secret && !$request->session()->get('two_factor_passed')) {
                return redirect()->route('two-factor.login');
            }
        }

        return $next($request);
    }
}
