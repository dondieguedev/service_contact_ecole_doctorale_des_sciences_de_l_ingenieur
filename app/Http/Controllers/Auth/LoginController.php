<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ServiceAcces;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()    {
        return view('auth.login');
    }

    public function store(Request $request)    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Identifiants incorrects.']);
        }

        $user = Auth::user();

        if (! $user->actif || ($user->bloque ?? false)) {
            Auth::logout();
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Votre compte est bloque ou desactive.']);
        }

        // Administrateur : acces total
        if ($user->role === 'administrateur') {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        // Autres : verifier les acces
        if (! ServiceAcces::aAcces($user, 'contact_service')) {
            Auth::logout();
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Acces non autorise au service Contact.']);
        }

        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
