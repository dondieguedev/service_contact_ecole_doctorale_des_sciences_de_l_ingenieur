<?php

namespace App\Http\Middleware;

use App\Models\ServiceAcces;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureContactAcces
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Admin : acces total
        if ($user->role === 'administrateur') {
            return $next($request);
        }

        // Verifier via table service_acces (geree par IAM)
        if (! ServiceAcces::aAcces($user, 'contact_service')) {
            Auth::logout();
            $request->session()->invalidate();
            return redirect()->route('login')
                ->withErrors(['email' => 'Acces non autorise au service Contact.']);
        }

        return $next($request);
    }
}
