<?php

declare(strict_types=1);

namespace Commet\Webhooks;

/** Fired when purchased credits reach their expiry date on a plan with a purchaseExpiry: the credits left from each purchase or manual adjustment due that day are removed. Credits are spent from the purchase that expires soonest, so only what was not spent expires. Crossing a threshold also fires credits.low or credits.depleted, and an automatic top-up below its threshold buys credits. */
final class CreditsPurchaseExpiredData
{
    public function __construct(
        public readonly string $subscriptionId,
        public readonly string $customerId,
        public readonly float $expiredCredits,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            subscriptionId: $data["subscriptionId"],
            customerId: $data["customerId"],
            expiredCredits: $data["expiredCredits"],
        );
    }
}
