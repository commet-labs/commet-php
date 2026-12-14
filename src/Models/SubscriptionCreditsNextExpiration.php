<?php

declare(strict_types=1);

namespace Commet\Models;

class SubscriptionCreditsNextExpiration implements \JsonSerializable
{
    public function __construct(
        public readonly float $amount,
        public readonly string $expiresAt,
    ) {}

    public function jsonSerialize(): object
    {
        $values = [];
        $values["amount"] = $this->amount;
        $values["expiresAt"] = $this->expiresAt;
        return (object) $values;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            amount: $data["amount"],
            expiresAt: $data["expires_at"],
        );
    }
}
