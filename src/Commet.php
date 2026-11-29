<?php

declare(strict_types=1);

namespace Commet;

use Commet\Resources\WebhooksResource;

class Commet
{
    use GeneratedResources;

    public readonly WebhooksResource $webhooks;

    public function __construct(
        string $apiKey,
        string $apiVersion = HttpClient::API_VERSION,
        float $timeout = 30.0,
        int $retries = 3,
        bool $telemetry = true,
        bool $debug = false,
        ?string $baseUrl = null,
    ) {
        if ($apiKey === '') {
            throw new \InvalidArgumentException('Commet SDK: API key is required');
        }

        if (!str_starts_with($apiKey, 'ck_') && !str_starts_with($apiKey, 'rk_')) {
            throw new \InvalidArgumentException('Commet SDK: Invalid API key format. Expected prefix ck_ or rk_');
        }

        $http = new HttpClient($apiKey, $apiVersion, $timeout, $retries, $telemetry, $debug, baseUrl: $baseUrl);

        $this->initResources($http);

        $this->webhooks = new WebhooksResource($http);
    }
}
