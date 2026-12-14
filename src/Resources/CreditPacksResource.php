<?php

declare(strict_types=1);

namespace Commet\Resources;

use Commet\HttpClient;
use Commet\Models\CreditPacksListResult;

class CreditPacksResource
{
    public function __construct(
        private readonly HttpClient $http,
    ) {}

    /**
     * Deprecated. Credit packs no longer exist and nothing changes. Customers buy credits by quantity at the plan's price per credit.
     * @return null
     * @deprecated
     */
    public function update(
        string $id,
        ?string $idempotencyKey = null,
    ): mixed {
        return $this->http->patch(
            "/credit-packs/{$id}",
            idempotencyKey: $idempotencyKey,
        )->data;
    }

    /**
     * Deprecated. Credit packs no longer exist and nothing changes. Customers buy credits by quantity at the plan's price per credit.
     * @return null
     * @deprecated
     */
    public function delete(
        string $id,
    ): mixed {
        return $this->http->delete(
            "/credit-packs/{$id}",
        )->data;
    }

    /**
     * Deprecated. Always an empty list: customers buy credits by quantity at the plan's price per credit.
     * @return CreditPacksListResult
     * @deprecated
     */
    public function list(

    ): CreditPacksListResult {
        $response = $this->http->get(
            "/credit-packs",
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid CreditPacksListResult response payload");
        }

        return CreditPacksListResult::fromArray($response->data);
    }

    /**
     * Deprecated. Credit packs no longer exist and nothing changes. Customers buy credits by quantity at the plan's price per credit.
     * @return null
     * @deprecated
     */
    public function create(
        ?string $idempotencyKey = null,
    ): mixed {
        return $this->http->post(
            "/credit-packs",
            idempotencyKey: $idempotencyKey,
        )->data;
    }
}
