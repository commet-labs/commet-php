<?php

declare(strict_types=1);

namespace Commet\Webhooks;

/** Fired when a merchant extends a running trial. The extension costs nothing. At the new trialEndsAt, Commet charges the saved payment method or, without one, moves the customer to the default plan or cancels the subscription if there is no default plan. If the end moves to a different UTC day, trial.will_end can fire again 3 days before the new end. */
final class TrialExtendedData
{
    public function __construct(
        public readonly string $subscriptionId,
        public readonly string $customerId,
        public readonly string $status,
        public readonly string $planId,
        public readonly string $planName,
        public readonly string $previousTrialEndsAt,
        public readonly string $trialEndsAt,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            subscriptionId: $data["subscriptionId"],
            customerId: $data["customerId"],
            status: $data["status"],
            planId: $data["planId"],
            planName: $data["planName"],
            previousTrialEndsAt: $data["previousTrialEndsAt"],
            trialEndsAt: $data["trialEndsAt"],
        );
    }
}
