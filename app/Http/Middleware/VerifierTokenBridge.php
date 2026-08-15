<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifierTokenBridge
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('X-Bridge-Token');

        if (! $token || $token !== config('services.bridge.token')) {
            abort(401, 'Token du service pont invalide.');
        }

        return $next($request);
    }
}
