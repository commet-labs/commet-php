<?php

declare(strict_types=1);

namespace Commet\Webhooks;

/** Fired when a customer buys a chosen quantity of credits through the API, an automatic top-up, or the customer portal and the payment succeeds. Purchased credits survive period resets, unlike plan credits, and expire only when the plan sets a purchaseExpiry. Plan-included credit grants fire credits.granted instead. */
final class CreditsPurchasedData
{
    public function __construct(
        public readonly string $subscriptionId,
        public readonly string $customerId,
        public readonly string $invoiceId,
        public readonly string $invoiceNumber,
        public readonly string $creditPackName,
        public readonly float $credits,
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
            invoiceId: $data["invoiceId"],
            invoiceNumber: $data["invoiceNumber"],
            creditPackName: $data["creditPackName"],
            credits: $data["credits"],
            expiresAt: $data["expiresAt"] ?? null,
        );
    }
}
