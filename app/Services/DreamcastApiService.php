<?php

namespace App\Services;

use App\Models\ApiLog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Client for the RegPlus Public API.
 * Docs: https://registration.vehub.live/RegPlusApi/docs/
 */
class DreamcastApiService
{
    protected string $baseUrl;
    protected int $eventId;
    protected int $clientId;
    protected string $clientSecret;
    protected int $cacheTtl;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('event.api.base_url'), '/');
        $this->eventId = (int) config('event.api.event_id');
        $this->clientId = (int) config('event.api.client_id');
        $this->clientSecret = (string) config('event.api.client_secret');
        $this->cacheTtl = (int) config('event.cache.ttl', 86400);
    }

    public function getEventId(): int
    {
        return $this->eventId;
    }

    /**
     * Get a bearer token (client credentials). Tokens live 15 days, so cache them.
     */
    public function getBearerToken(): ?string
    {
        $cacheKey = "regplus_token_{$this->clientId}";

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $response = $this->makeRequest("{$this->baseUrl}/oauth/authentication", 'POST', [
            'grant_type' => 'client_credentials',
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
        ]);

        if (empty($response['access_token'])) {
            return null;
        }

        $expiresIn = (int) ($response['expires_in'] ?? 3600);
        Cache::put($cacheKey, $response['access_token'], max(60, $expiresIn - 300));

        return $response['access_token'];
    }

    public function clearToken(): void
    {
        Cache::forget("regplus_token_{$this->clientId}");
    }

    /**
     * Raw HTTP call with error capture and a local api_logs row.
     */
    protected function makeRequest(string $url, string $method = 'GET', array $data = [], array $headers = []): array
    {
        $method = strtoupper($method);
        $client = Http::timeout(30)->withHeaders(array_merge(['Accept' => 'application/json'], $headers));

        $statusCode = 500;

        try {
            $response = match ($method) {
                'POST' => $client->asJson()->post($url, $data),
                'PATCH' => $client->asJson()->patch($url, $data),
                'PUT' => $client->asJson()->put($url, $data),
                default => $client->get($url, $data),
            };

            $statusCode = $response->status();
            $responseJson = $response->json() ?? [];

            // Normalise: problem+json bodies always carry `status`; make sure it is set
            if (!$response->successful() && !isset($responseJson['status'])) {
                $responseJson['status'] = $statusCode;
            }
        } catch (\Exception $e) {
            Log::error("RegPlus API call failed: {$method} {$url} - " . $e->getMessage());
            $responseJson = [
                'status' => 0,
                'code' => 'network_error',
                'message' => 'Network error connecting to the registration server.',
            ];
        }

        $this->log($url, $method, $this->redact($data), $responseJson, $statusCode);

        return $responseJson;
    }

    /**
     * Authenticated request; refreshes the token once on 401.
     */
    protected function makeAuthRequest(string $url, string $method = 'GET', array $data = []): array
    {
        $response = $this->makeRequest($url, $method, $data, [
            'Authorization' => 'Bearer ' . $this->getBearerToken(),
        ]);

        if (($response['status'] ?? null) === 401) {
            $this->clearToken();
            $response = $this->makeRequest($url, $method, $data, [
                'Authorization' => 'Bearer ' . $this->getBearerToken(),
            ]);
        }

        return $response;
    }

    protected function cached(string $key, bool $bypassCache, callable $fetch): array
    {
        if (!$bypassCache && Cache::has($key)) {
            return Cache::get($key) ?? [];
        }

        $data = $fetch();

        if (!empty($data)) {
            Cache::put($key, $data, $this->cacheTtl);
        }

        return $data;
    }

    public function getEventDetails(bool $bypassCache = false): array
    {
        return $this->cached("regplus_event_{$this->eventId}", $bypassCache, function () {
            $response = $this->makeAuthRequest("{$this->baseUrl}/events/{$this->eventId}");
            return $response['data'] ?? [];
        });
    }

    /**
     * Active top-level categories (e.g. Delegate, Faculty, ...).
     */
    public function getCategories(bool $bypassCache = false): array
    {
        return $this->cached("regplus_categories_{$this->eventId}", $bypassCache, function () {
            $response = $this->makeAuthRequest("{$this->baseUrl}/events/{$this->eventId}/categories", 'GET', [
                'perPage' => 100,
            ]);

            return array_values(array_filter(
                $response['data'] ?? [],
                fn ($c) => filter_var($c['status'] ?? false, FILTER_VALIDATE_BOOLEAN)
            ));
        });
    }

    /**
     * Active subcategories (tickets) of a category.
     */
    public function getSubcategories(int|string $categoryId, bool $bypassCache = false): array
    {
        return $this->cached("regplus_subcategories_{$this->eventId}_{$categoryId}", $bypassCache, function () use ($categoryId) {
            $response = $this->makeAuthRequest(
                "{$this->baseUrl}/events/{$this->eventId}/categories/{$categoryId}/subcategories",
                'GET',
                ['perPage' => 100]
            );

            return array_values(array_filter(
                $response['data'] ?? [],
                fn ($s) => filter_var($s['status'] ?? false, FILTER_VALIDATE_BOOLEAN)
            ));
        });
    }

    /**
     * All registration form fields of the event (filter per ticket with categorySettings).
     */
    public function getFormFields(bool $bypassCache = false): array
    {
        return $this->cached("regplus_form_{$this->eventId}", $bypassCache, function () {
            $response = $this->makeAuthRequest("{$this->baseUrl}/events/{$this->eventId}/form");
            return $response['data'] ?? [];
        });
    }

    /**
     * Create one guest. $guest holds form fields (snake_case names) plus `categories`.
     */
    public function createGuest(array $guest, bool $sendCommunications = true): array
    {
        return $this->makeAuthRequest("{$this->baseUrl}/events/{$this->eventId}/guests", 'POST', [
            'guests' => [$guest],
            'sendCommunications' => $sendCommunications,
        ]);
    }

    /**
     * Upload media (multipart). type: e.g. 'profile_picture' or 'attachment'.
     */
    public function uploadMedia(string $filePath, string $type = 'attachment'): array
    {
        $url = "{$this->baseUrl}/events/{$this->eventId}/media/upload";
        $statusCode = 500;

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $this->getBearerToken(),
            ])
                ->timeout(60)
                ->attach('media', file_get_contents($filePath), basename($filePath))
                ->post($url, ['type' => $type]);

            $statusCode = $response->status();
            $responseJson = $response->json() ?? [];
        } catch (\Exception $e) {
            Log::error('RegPlus media upload failed: ' . $e->getMessage());
            $responseJson = ['status' => 0, 'code' => 'network_error', 'message' => 'Upload connection failed.'];
        }

        $this->log($url, 'POST', ['type' => $type, 'filename' => basename($filePath)], $responseJson, $statusCode);

        return $responseJson;
    }

    protected function redact(array $data): array
    {
        if (isset($data['client_secret'])) {
            $data['client_secret'] = '***';
        }

        return $data;
    }

    protected function log(string $url, string $method, array $payload, array $response, int $statusCode): void
    {
        if (isset($response['access_token'])) {
            $response['access_token'] = '***';
        }

        try {
            ApiLog::create([
                'url' => $url,
                'method' => $method,
                'payload' => $payload,
                'response' => $response,
                'status_code' => $statusCode,
            ]);
        } catch (\Exception $e) {
            Log::warning('Could not write API log: ' . $e->getMessage());
        }
    }
}
