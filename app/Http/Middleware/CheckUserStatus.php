<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->active === false) {
            auth()->logout();

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Your account has been disabled']);
        }

        return $next($request);
    }
}