<?php

declare(strict_types=1);

namespace Commet\Webhooks;

/** Fired when loaded balance reaches its expiry date on a plan with a purchaseExpiry: what is left of each top-up or manual adjustment due that day is removed. Loaded balance is spent from the top-up that expires soonest, so only what was not spent expires. Crossing a threshold also fires balance.low or balance.depleted, and an automatic top-up below its threshold loads balance. */
final class BalancePurchaseExpiredData
{
    public function __construct(
        public readonly string $subscriptionId,
        public readonly string $customerId,
        public readonly float $expiredAmount,
        public readonly string $currency,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            subscriptionId: $data["subscriptionId"],
            customerId: $data["customerId"],
            expiredAmount: $data["expiredAmount"],
            currency: $data["currency"],
        );
    }
}
