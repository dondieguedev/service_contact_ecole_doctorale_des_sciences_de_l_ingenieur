<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactConfig;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotifierController extends Controller
{
    public function __construct(private NotificationService $notif) {}

    /**
     * Point d'entree unique pour tous les services qui veulent envoyer une notification
     * POST /api/interne/notifier
     * {
     *   "service_slug": "attestations_service",
     *   "email": "dest@example.com",
     *   "whatsapp": "+22997000000",   (optionnel)
     *   "sujet": "Activation de votre compte",
     *   "contenu": "Bonjour...",
     *   "user_id": 5                  (optionnel, pour le journal)
     * }
     */
    public function envoyer(Request $request)
    {
        $data = $request->validate([
            'service_slug' => 'required|string|max:60',
            'email'        => 'required|email',
            'whatsapp'     => 'nullable|string|max:25',
            'sujet'        => 'required|string|max:255',
            'contenu'      => 'required|string',
            'user_id'      => 'nullable|integer',
        ]);

        $resultats = $this->notif->envoyer(
            serviceSlug: $data['service_slug'],
            destinataireEmail: $data['email'],
            destinataireWa: $data['whatsapp'] ?? null,
            sujet: $data['sujet'],
            contenu: $data['contenu'],
            userId: $data['user_id'] ?? null
        );

        return response()->json([
            'success'   => true,
            'resultats' => $resultats,
        ]);
    }

    /**
     * Retourne la config canaux d'un service
     * GET /api/interne/config/{serviceSlug}
     */
    public function config(string $serviceSlug)
    {
        $config = ContactConfig::pourService($serviceSlug);
        return response()->json([
            'service_slug'   => $config->service_slug,
            'mail_actif'     => $config->mail_actif,
            'whatsapp_actif' => $config->whatsapp_actif,
        ]);
    }
}
