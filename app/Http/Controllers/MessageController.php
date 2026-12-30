<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\ContactReponse;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $statut = $request->query('statut', 'tous');

        $query = ContactMessage::with('reponses')->latest();
        if ($statut !== 'tous') $query->where('statut', $statut);

        $compteurs = [
            'tous'    => ContactMessage::count(),
            'nouveau' => ContactMessage::where('statut', 'nouveau')->count(),
            'lu'      => ContactMessage::where('statut', 'lu')->count(),
            'repondu' => ContactMessage::where('statut', 'repondu')->count(),
        ];

        $liste = $query->paginate(20)->withQueryString();
        return view('messages.index', compact('liste', 'statut', 'compteurs'));
    }

    public function show(ContactMessage $message)
    {
        if ($message->statut === 'nouveau') {
            $message->update(['statut' => 'lu']);
        }
        $message->load('reponses.envoyePar');
        return view('messages.show', compact('message'));
    }

    public function repondre(Request $request, ContactMessage $message, NotificationService $notif)
    {
        $data = $request->validate([
            'contenu' => 'required|string|max:3000',
        ]);

        $reponse = ContactReponse::create([
            'message_id'  => $message->id,
            'contenu'     => $data['contenu'],
            'envoye_par'  => auth()->id(),
            'mail_statut' => 'en_attente',
            'wa_statut'   => 'en_attente',
        ]);

        $corps = "Bonjour {$message->nom},\n\n{$data['contenu']}\n\nCordialement,\nL'equipe ED-SDI";

        $resultats = $notif->envoyer(
            serviceSlug: 'contact_service',
            destinataireEmail: $message->email,
            destinataireWa: $message->whatsapp,
            sujet: "Re: {$message->sujet}",
            contenu: $corps,
            userId: auth()->id()
        );

        $reponse->update([
            'mail_statut'   => isset($resultats['mail'])      ? ($resultats['mail']['success']      ? 'envoye' : 'echec') : 'non_applicable',
            'wa_statut'     => isset($resultats['whatsapp'])  ? ($resultats['whatsapp']['success']  ? 'envoye' : 'echec') : 'non_applicable',
            'wa_message_id' => $resultats['whatsapp']['message_id'] ?? null,
        ]);

        $message->update(['statut' => 'repondu']);

        return back()->with('ok', 'Reponse envoyee.');
    }
}
