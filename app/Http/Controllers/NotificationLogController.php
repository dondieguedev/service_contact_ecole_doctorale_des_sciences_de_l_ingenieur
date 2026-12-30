<?php

namespace App\Http\Controllers;

use App\Models\NotificationLog;
use App\Services\ConvessaService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationLogController extends Controller
{
    public function index(Request $request)
    {
        $statut  = $request->query('statut', 'tous');
        $canal   = $request->query('canal', 'tous');
        $service = $request->query('service', 'tous');

        $query = NotificationLog::with('user')->latest();

        if ($statut !== 'tous')  $query->where('statut', $statut);
        if ($canal !== 'tous')   $query->where('canal', $canal);
        if ($service !== 'tous') $query->where('service_slug', $service);

        $compteurs = [
            'tous'       => NotificationLog::count(),
            'en_attente' => NotificationLog::where('statut', 'en_attente')->count(),
            'envoye'     => NotificationLog::where('statut', 'envoye')->count(),
            'echec'      => NotificationLog::where('statut', 'echec')->count(),
        ];

        $services = NotificationLog::distinct()->pluck('service_slug')->sort()->values();
        $liste    = $query->paginate(30)->withQueryString();

        return view('notifications.index', compact('liste', 'statut', 'canal', 'service', 'compteurs', 'services'));
    }

    public function synchroniser(int $logId, ConvessaService $convessa)
    {
        $log = NotificationLog::findOrFail($logId);

        if ($log->canal !== 'whatsapp' || ! $log->convessa_message_id) {
            return back()->withErrors('Synchronisation impossible : pas de message WhatsApp associe.');
        }

        $result = $convessa->statut($log->convessa_message_id);

        if ($result['success']) {
            $statut = match ($result['data']['status'] ?? '') {
                'sent', 'delivered' => 'envoye',
                'failed'            => 'echec',
                default             => $log->statut,
            };
            $log->update(['statut' => $statut]);
            return back()->with('ok', "Statut mis a jour : {$statut}.");
        }

        return back()->withErrors("Impossible de recuperer le statut : " . ($result['error'] ?? 'erreur inconnue'));
    }

    public function renvoyer(int $logId, NotificationService $notif)
    {
        $log = NotificationLog::findOrFail($logId);

        if ($log->statut !== 'echec') {
            return back()->withErrors('Seuls les messages echoues peuvent etre renvoyes.');
        }

        // Reinitialiser le statut avant renvoi
        $log->update(['statut' => 'en_attente', 'erreur' => null]);

        $resultats = $notif->envoyer(
            serviceSlug: $log->service_slug,
            destinataireEmail: $log->canal === 'mail' ? $log->destinataire : 'noreply@ed-sdi.bj',
            destinataireWa: $log->canal === 'whatsapp' ? $log->destinataire : null,
            sujet: $log->sujet ?? 'Renvoi',
            contenu: $log->contenu,
            userId: auth()->id()
        );

        return back()->with('ok', 'Message renvoye.');
    }

    public function webhookConvessa(Request $request)
    {
        $event     = $request->input('event');
        $messageId = $request->input('messageId');

        if (! $event || ! $messageId) {
            return response()->json(['ok' => false], 400);
        }

        $log = NotificationLog::where('convessa_message_id', $messageId)->first();

        if ($log) {
            $statut = match ($event) {
                'message.sent'   => 'envoye',
                'message.failed' => 'echec',
                default          => null,
            };
            if ($statut) {
                $erreur = $event === 'message.failed' ? ($request->input('error') ?? 'Echec Convessa') : null;
                $log->update(['statut' => $statut, 'erreur' => $erreur]);
            }
        }

        return response()->json(['ok' => true]);
    }
}
