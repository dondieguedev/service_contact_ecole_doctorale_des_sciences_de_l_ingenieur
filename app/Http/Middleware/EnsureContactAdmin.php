<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureContactAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::user()?->role !== 'administrateur') {
            abort(403, 'Acces reserve aux administrateurs.');
        }
        return $next($request);
    }
}
