<?php

declare(strict_types=1);

namespace Commet\Models;

class UpdatePlanDraftParamsRulesCreditPurchaseTiersItem implements \JsonSerializable
{
    public function __construct(
        public readonly int $fromQuantity,
        public readonly int $unitPrice,
    ) {}

    public function jsonSerialize(): object
    {
        $values = [];
        $values["fromQuantity"] = $this->fromQuantity;
        $values["unitPrice"] = $this->unitPrice;
        return (object) $values;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            fromQuantity: $data["from_quantity"],
            unitPrice: $data["unit_price"],
        );
    }
}
