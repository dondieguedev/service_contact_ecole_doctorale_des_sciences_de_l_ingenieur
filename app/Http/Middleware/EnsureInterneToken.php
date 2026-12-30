<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureInterneToken
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->header('X-Interne-Token');

        if (! $token || $token !== config('services.interne_token')) {
            return response()->json(['error' => 'Token interne invalide.'], 401);
        }

        return $next($request);
    }
}
