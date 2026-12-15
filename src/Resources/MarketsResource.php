<?php

declare(strict_types=1);

namespace Commet\Resources;

use Commet\HttpClient;
use Commet\Models\Market;
use Commet\Models\MarketsListResult;

class MarketsResource
{
    public function __construct(
        private readonly HttpClient $http,
    ) {}

    /**
     * Deprecated. Markets are no longer available. Always returns 404.
     * @return Market
     * @deprecated
     */
    public function get(
        string $id,
    ): Market {
        $response = $this->http->get(
            "/markets/{$id}",
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Market response payload");
        }

        return Market::fromArray($response->data);
    }

    /**
     * Deprecated. Markets are no longer available. Always returns 410 without changing anything.
     * @return null
     * @deprecated
     */
    public function update(
        string $id,
        ?string $idempotencyKey = null,
    ): mixed {
        return $this->http->patch(
            "/markets/{$id}",
            idempotencyKey: $idempotencyKey,
        )->data;
    }

    /**
     * Deprecated. Markets are no longer available. Always returns 410 without changing anything.
     * @return null
     * @deprecated
     */
    public function delete(
        string $id,
    ): mixed {
        return $this->http->delete(
            "/markets/{$id}",
        )->data;
    }

    /**
     * Deprecated. Markets are no longer available. Always returns an empty list.
     * @return MarketsListResult
     * @deprecated
     */
    public function list(

    ): MarketsListResult {
        $response = $this->http->get(
            "/markets",
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid MarketsListResult response payload");
        }

        return MarketsListResult::fromArray($response->data);
    }

    /**
     * Deprecated. Markets are no longer available. Always returns 410 without changing anything.
     * @return null
     * @deprecated
     */
    public function create(
        ?string $idempotencyKey = null,
    ): mixed {
        return $this->http->post(
            "/markets",
            idempotencyKey: $idempotencyKey,
        )->data;
    }
}
