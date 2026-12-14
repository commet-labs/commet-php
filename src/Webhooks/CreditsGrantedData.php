<?php

declare(strict_types=1);

namespace Commet\Webhooks;

/** Fired when non-purchase credits are granted to a subscription: plan-included credits at the start of each billing period, or a manual adjustment from the dashboard. Credit purchases through the API, automatic top-ups, or the customer portal fire credits.purchased instead. */
final class CreditsGrantedData
{
    public function __construct(
        public readonly string $subscriptionId,
        public readonly string $customerId,
        public readonly float $credits,
        public readonly string $reason,
        public readonly ?string $expiresAt,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            subscriptionId: $data["subscriptionId"],
            customerId: $data["customerId"],
            credits: $data["credits"],
            reason: $data["reason"],
            expiresAt: $data["expiresAt"] ?? null,
        );
    }
}
