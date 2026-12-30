<?php

declare(strict_types=1);

namespace Commet\Resources;

use Commet\HttpClient;
use Commet\Models\CreateOfferParamsPhasesItem;
use Commet\Models\DeletedOffer;
use Commet\Models\Offer;
use Commet\Models\OffersListResult;
use Commet\Models\UpdateOfferParamsPhasesItem;

class OffersResource
{
    public function __construct(
        private readonly HttpClient $http,
    ) {}

    /**
     * Retrieve reusable offer terms by public ID.
     * @return Offer
     */
    public function get(
        string $id,
    ): Offer {
        $response = $this->http->get(
            "/offers/{$id}",
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Offer response payload");
        }

        return Offer::fromArray($response->data);
    }

    /**
     * Update an offer. Prices, benefits, phase order and durations can change until a checkout or subscription first uses the offer, before any payment; a promo code on a new subscription counts once the customer opens the checkout, and a prepayment once it is paid. After that they stay locked, even if the offer is paused or the checkout is abandoned. Include all published prices unchanged when adding missing currencies to a used offer. Replacing or omitting locked terms returns 409 offer_terms_locked. Create another offer for different terms. Accepted applications keep their original terms.
     * @param UpdateOfferParamsPhasesItem[] $phases
     * @param array<string, mixed>|null $metadata
     * @param string[]|null $planIds
     * @return Offer
     */
    public function update(
        string $id,
        string $name,
        array $phases,
        ?array $metadata = null,
        ?string $startsAt = null,
        ?string $endsAt = null,
        ?bool $active = null,
        ?array $planIds = null,
        ?string $billingInterval = null,
        ?string $idempotencyKey = null,
    ): Offer {
        $response = $this->http->patch(
            "/offers/{$id}",
            HttpClient::buildBody([
                "name" => $name,
                "phases" => $phases,
                "metadata" => $metadata,
                "starts_at" => $startsAt,
                "ends_at" => $endsAt,
                "active" => $active,
                "plan_ids" => $planIds,
                "billing_interval" => $billingInterval,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Offer response payload");
        }

        return Offer::fromArray($response->data);
    }

    /**
     * Soft-delete an Offer. Existing applications and their accepted terms remain available for billing and audit.
     * @return DeletedOffer
     */
    public function delete(
        string $id,
    ): DeletedOffer {
        $response = $this->http->delete(
            "/offers/{$id}",
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid DeletedOffer response payload");
        }

        return DeletedOffer::fromArray($response->data);
    }

    /**
     * List reusable offer terms. Offers are independent from plans, prices, eligibility, and distribution channels.
     * @return OffersListResult
     */
    public function list(
        ?string $cursor = null,
        ?int $limit = null,
        ?bool $active = null,
    ): OffersListResult {
        $response = $this->http->get(
            "/offers",
            HttpClient::buildBody([
                "cursor" => $cursor,
                "limit" => $limit,
                "active" => $active,
            ]),
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid OffersListResult response payload");
        }

        return OffersListResult::fromArray($response->data);
    }

    /**
     * Create reusable offer terms. An offer applies to any plan and billing interval unless `planIds` or `billingInterval` limit it. Terms can change until a checkout or subscription first uses the offer.
     * @param CreateOfferParamsPhasesItem[] $phases
     * @param array<string, mixed>|null $metadata
     * @param string[]|null $planIds
     * @return Offer
     */
    public function create(
        string $name,
        array $phases,
        ?array $metadata = null,
        ?string $startsAt = null,
        ?string $endsAt = null,
        ?bool $active = null,
        ?array $planIds = null,
        ?string $billingInterval = null,
        ?string $idempotencyKey = null,
    ): Offer {
        $response = $this->http->post(
            "/offers",
            HttpClient::buildBody([
                "name" => $name,
                "phases" => $phases,
                "metadata" => $metadata,
                "starts_at" => $startsAt,
                "ends_at" => $endsAt,
                "active" => $active,
                "plan_ids" => $planIds,
                "billing_interval" => $billingInterval,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Offer response payload");
        }

        return Offer::fromArray($response->data);
    }
}
