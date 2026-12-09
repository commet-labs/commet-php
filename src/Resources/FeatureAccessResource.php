<?php

declare(strict_types=1);

namespace Commet\Resources;

use Commet\HttpClient;
use Commet\Models\FeatureAccess;
use Commet\Models\FeatureAccessFallback;
use Commet\Models\FeatureAccessListResult;

class FeatureAccessResource
{
    public function __construct(
        private readonly HttpClient $http,
    ) {}

    /**
     * Get one feature's access and current usage for a customer. To evaluate a prospective consumption, use POST /usage/check. When Commet does not answer (a 5xx, a timeout or a network error after the retries), the SDK returns FeatureAccessFallback with allowed and fallback set to true instead of failing, so an outage never blocks access.
     * @return FeatureAccess
     */
    public function get(
        string $code,
        string $customerId,
    ): FeatureAccess {
        try {
            $response = $this->http->get(
                "/feature-access/{$code}",
                HttpClient::buildBody([
                    "customer_id" => $customerId,
                ]),
            );
        } catch (\Throwable $error) {
            if (!HttpClient::isCommetUnavailable($error)) {
                throw $error;
            }

            return new FeatureAccessFallback(
                allowed: true,
                fallback: true,
                code: $code,
            );
        }

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid FeatureAccess response payload");
        }

        return FeatureAccess::fromArray($response->data);
    }

    /**
     * List a customer's feature access and current usage.
     * @return FeatureAccessListResult
     */
    public function list(
        string $customerId,
    ): FeatureAccessListResult {
        $response = $this->http->get(
            "/feature-access",
            HttpClient::buildBody([
                "customer_id" => $customerId,
            ]),
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid FeatureAccessListResult response payload");
        }

        return FeatureAccessListResult::fromArray($response->data);
    }
}
