<?php

declare(strict_types=1);

namespace Commet\Models;

class UpdatePlanDraftParamsRulesTopUpTiersItem implements \JsonSerializable
{
    public function __construct(
        public readonly int $fromAmount,
        public readonly int $unitPrice,
    ) {}

    public function jsonSerialize(): object
    {
        $values = [];
        $values["fromAmount"] = $this->fromAmount;
        $values["unitPrice"] = $this->unitPrice;
        return (object) $values;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            fromAmount: $data["from_amount"],
            unitPrice: $data["unit_price"],
        );
    }
}
