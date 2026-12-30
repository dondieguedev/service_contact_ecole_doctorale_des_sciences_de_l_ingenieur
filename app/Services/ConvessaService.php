<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ConvessaService
{
    private string $apiKey;
    private string $baseUrl;

    public function __construct()
    {
        $this->apiKey  = config('services.convessa.key', '');
        $this->baseUrl = rtrim(config('services.convessa.url', ''), '/');
    }

    public function envoyer(string|array $to, string $message, ?array $media = null): array
    {
        $payload = ['to' => $to, 'message' => $message];
        if ($media) {
            $payload['media'] = $media;
        }

        try {
            $response = Http::withHeaders(['X-Api-Key' => $this->apiKey])
                ->timeout(15)
                ->post("{$this->baseUrl}/api/v1/send", $payload);

            if ($response->successful()) {
                return ['success' => true, 'data' => $response->json()];
            }

            $error = $response->json('error.message') ?? "Erreur HTTP {$response->status()}";
            Log::warning("Convessa erreur {$response->status()}: {$error}", ['to' => $to]);
            return ['success' => false, 'error' => $error, 'code' => $response->json('error.code')];

        } catch (\Exception $e) {
            Log::error("Convessa exception: {$e->getMessage()}");
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function statut(string $messageId): array
    {
        try {
            $response = Http::withHeaders(['X-Api-Key' => $this->apiKey])
                ->timeout(10)
                ->get("{$this->baseUrl}/api/v1/send/status/{$messageId}");

            if ($response->successful()) {
                return ['success' => true, 'data' => $response->json()];
            }
            return ['success' => false, 'error' => $response->json('error.message')];
        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function historique(int $limit = 50): array
    {
        try {
            $response = Http::withHeaders(['X-Api-Key' => $this->apiKey])
                ->timeout(10)
                ->get("{$this->baseUrl}/api/v1/send/history", ['limit' => $limit]);

            if ($response->successful()) {
                return ['success' => true, 'data' => $response->json()];
            }
            return ['success' => false, 'error' => $response->json('error.message')];
        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function statutSession(): array
    {
        try {
            $response = Http::withHeaders(['X-Api-Key' => $this->apiKey])
                ->timeout(10)
                ->get("{$this->baseUrl}/api/v1/session/info");

            if ($response->successful()) {
                return ['success' => true, 'data' => $response->json()];
            }
            return ['success' => false, 'error' => $response->json('error.message')];
        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function estConnecte(): bool
    {
        $result = $this->statutSession();
        return $result['success'] && ($result['data']['status'] ?? '') === 'connected';
    }
}
