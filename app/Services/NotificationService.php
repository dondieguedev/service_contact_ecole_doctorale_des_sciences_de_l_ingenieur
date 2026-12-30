<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Message;

class NotificationService
{
    public function __construct(private ConvessaService $convessa) {}

    /**
     * Envoyer une notification selon la config du service contact_config
     * Si WA actif + mail actif -> les deux
     * Si WA actif seulement -> WA, fallback mail si echec
     * Si mail actif seulement -> mail
     * Si aucun -> mail force (fallback)
     */
    public function envoyer(
        string $serviceSlug,
        string $destinataireEmail,
        ?string $destinataireWa,
        string $sujet,
        string $contenu,
        ?int $userId = null
    ): array {
        $config = DB::table('contact_config')->where('service_slug', $serviceSlug)->first();

        $mailActif = $config ? (bool) $config->mail_actif : true;
        $waActif   = $config ? (bool) $config->whatsapp_actif : false;

        // Fallback : si aucun canal actif, forcer mail
        if (! $mailActif && ! $waActif) {
            $mailActif = true;
        }

        $resultats = [];

        if ($mailActif) {
            $resultats['mail'] = $this->envoyerMail($serviceSlug, $destinataireEmail, $sujet, $contenu, $userId);
        }

        if ($waActif) {
            if ($destinataireWa) {
                $resultats['whatsapp'] = $this->envoyerWhatsapp($serviceSlug, $destinataireWa, $sujet, $contenu, $userId);

                // Si WA echoue et mail pas encore envoye -> fallback mail
                if (! $resultats['whatsapp']['success'] && ! $mailActif) {
                    $resultats['mail_fallback'] = $this->envoyerMail($serviceSlug, $destinataireEmail, $sujet, $contenu, $userId);
                }
            } else {
                // WA actif mais pas de numero : fallback mail si pas deja envoye
                if (! $mailActif) {
                    $resultats['mail_fallback'] = $this->envoyerMail($serviceSlug, $destinataireEmail, $sujet, $contenu, $userId);
                }
            }
        }

        return $resultats;
    }

    private function envoyerMail(string $serviceSlug, string $email, string $sujet, string $contenu, ?int $userId): array
    {
        $logId = DB::table('notifications_log')->insertGetId([
            'service_slug' => $serviceSlug,
            'canal'        => 'mail',
            'destinataire' => $email,
            'sujet'        => $sujet,
            'contenu'      => $contenu,
            'statut'       => 'en_attente',
            'user_id'      => $userId,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        try {
            Mail::raw($contenu, function (Message $m) use ($email, $sujet) {
                $m->to($email)->subject($sujet);
            });

            DB::table('notifications_log')->where('id', $logId)->update(['statut' => 'envoye', 'updated_at' => now()]);
            return ['success' => true, 'log_id' => $logId];

        } catch (\Exception $e) {
            DB::table('notifications_log')->where('id', $logId)->update(['statut' => 'echec', 'erreur' => $e->getMessage(), 'updated_at' => now()]);
            return ['success' => false, 'error' => $e->getMessage(), 'log_id' => $logId];
        }
    }

    private function envoyerWhatsapp(string $serviceSlug, string $numero, string $sujet, string $contenu, ?int $userId): array
    {
        $texte = "*{$sujet}*\n\n{$contenu}";

        $logId = DB::table('notifications_log')->insertGetId([
            'service_slug' => $serviceSlug,
            'canal'        => 'whatsapp',
            'destinataire' => $numero,
            'sujet'        => $sujet,
            'contenu'      => $texte,
            'statut'       => 'en_attente',
            'user_id'      => $userId,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        $result = $this->convessa->envoyer($numero, $texte);

        if ($result['success']) {
            $messageId = $result['data']['messages'][0]['messageId'] ?? null;
            DB::table('notifications_log')->where('id', $logId)->update([
                'statut'              => 'envoye',
                'convessa_message_id' => $messageId,
                'updated_at'          => now(),
            ]);
            return ['success' => true, 'log_id' => $logId, 'message_id' => $messageId];
        }

        $erreur = $result['error'] ?? 'Erreur inconnue';
        DB::table('notifications_log')->where('id', $logId)->update(['statut' => 'echec', 'erreur' => $erreur, 'updated_at' => now()]);
        return ['success' => false, 'error' => $erreur, 'log_id' => $logId];
    }
}
