<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFounderSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->boolean('kasierin_founder_authenticated')) {
            return redirect()->route('platform.login');
        }

        return $next($request);
    }
}
