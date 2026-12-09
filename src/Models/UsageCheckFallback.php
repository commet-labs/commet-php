<?php

declare(strict_types=1);

namespace Commet\Models;

/** What the SDK returns in place of UsageCheck when Commet does not answer: a 5xx, a timeout or a network error after the SDK's retries. Access is granted so an outage never blocks your product. */
class UsageCheckFallback extends UsageCheck implements \JsonSerializable
{
    public function __construct(
        public readonly bool $allowed,
        public readonly bool $fallback,
        public readonly string $featureCode,
        public readonly int $quantity,
    ) {}

    public function jsonSerialize(): object
    {
        $values = [];
        $values["allowed"] = $this->allowed;
        $values["fallback"] = $this->fallback;
        $values["featureCode"] = $this->featureCode;
        $values["quantity"] = $this->quantity;
        return (object) $values;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            allowed: $data["allowed"],
            fallback: $data["fallback"],
            featureCode: $data["feature_code"],
            quantity: $data["quantity"],
        );
    }
}
