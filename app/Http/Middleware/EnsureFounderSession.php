<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFounderSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('kasierin_founder_authenticated', false)) {
            return redirect()->route('platform.login');
        }

        return $next($request);
    }
}
