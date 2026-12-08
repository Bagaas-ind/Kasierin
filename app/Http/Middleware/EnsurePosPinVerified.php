<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePosPinVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->pos_pin) {
            return redirect()->route('modules.show', 'settings')
                ->with('error', 'Atur PIN Kasir terlebih dahulu sebelum membuka POS.');
        }

        $verifiedAt = (int) $request->session()->get('pos_pin_verified_at', 0);
        $verifiedUser = (int) $request->session()->get('pos_pin_verified_user_id', 0);

        if ($verifiedUser !== (int) $user->id || $verifiedAt < now()->subHours(8)->timestamp) {
            $request->session()->forget(['pos_pin_verified_at', 'pos_pin_verified_user_id']);
            return redirect()->route('pos-pin.unlock');
        }

        $response = $next($request);
        $response->headers->set('X-Kasierin-Offline-Until', (string) ($verifiedAt + (8 * 60 * 60)));

        return $response;
    }
}
