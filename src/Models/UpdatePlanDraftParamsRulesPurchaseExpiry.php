<?php

declare(strict_types=1);

namespace Commet\Models;

class UpdatePlanDraftParamsRulesPurchaseExpiry implements \JsonSerializable
{
    public function __construct(
        public readonly int $count,
        public readonly string $interval,
    ) {}

    public function jsonSerialize(): object
    {
        $values = [];
        $values["count"] = $this->count;
        $values["interval"] = $this->interval;
        return (object) $values;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            count: $data["count"],
            interval: $data["interval"],
        );
    }
}
