<?php

declare(strict_types=1);

namespace Commet\Models;

/** What the SDK returns in place of FeatureAccess when Commet does not answer: a 5xx, a timeout or a network error after the SDK's retries. Access is granted so an outage never blocks your product. */
class FeatureAccessFallback extends FeatureAccess implements \JsonSerializable
{
    public function __construct(
        public readonly bool $allowed,
        public readonly bool $fallback,
        public readonly string $code,
    ) {}

    public function jsonSerialize(): object
    {
        $values = [];
        $values["allowed"] = $this->allowed;
        $values["fallback"] = $this->fallback;
        $values["code"] = $this->code;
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
            code: $data["code"],
        );
    }
}
