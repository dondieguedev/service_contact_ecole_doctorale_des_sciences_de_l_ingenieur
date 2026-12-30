<?php

namespace App\Http\Controllers;

use App\Models\ContactConfig;
use Illuminate\Http\Request;

class ConfigController extends Controller
{
    public function index()
    {
        $configs = ContactConfig::orderBy('service_slug')->get();
        return view('config.index', compact('configs'));
    }

    public function updateCanaux(Request $request, string $serviceSlug)
    {
        $request->validate([
            'mail_actif'      => 'boolean',
            'whatsapp_actif'  => 'boolean',
        ]);

        ContactConfig::updateOrCreate(
            ['service_slug' => $serviceSlug],
            [
                'mail_actif'     => $request->boolean('mail_actif'),
                'whatsapp_actif' => $request->boolean('whatsapp_actif'),
            ]
        );

        return back()->with('ok', "Configuration de {$serviceSlug} mise a jour.");
    }

    public function ajouterService(Request $request)
    {
        $data = $request->validate([
            'service_slug' => 'required|string|max:60|unique:contact_config,service_slug',
        ]);

        ContactConfig::create([
            'service_slug'   => $data['service_slug'],
            'mail_actif'     => true,
            'whatsapp_actif' => false,
        ]);

        return back()->with('ok', "Service {$data['service_slug']} ajoute.");
    }
}
