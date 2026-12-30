<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\NotificationLog;
use App\Services\ConvessaService;

class DashboardController extends Controller
{
    public function __invoke(ConvessaService $convessa)
    {
        $stats = [
            'messages_nouveaux' => ContactMessage::where('statut', 'nouveau')->count(),
            'messages_total'    => ContactMessage::count(),
            'notifs_echec'      => NotificationLog::where('statut', 'echec')->count(),
            'notifs_envoyes'    => NotificationLog::where('statut', 'envoye')->count(),
            'notifs_total'      => NotificationLog::count(),
        ];

        $wa = $convessa->statutSession();
        $wa_connecte = ($wa['data']['status'] ?? '') === 'connected';

        $derniers_messages = ContactMessage::latest()->take(5)->get();
        $derniers_logs     = NotificationLog::with('user')->latest()->take(10)->get();

        return view('dashboard', compact('stats', 'wa_connecte', 'wa', 'derniers_messages', 'derniers_logs'));
    }
}
