<?php

declare(strict_types=1);

namespace Commet\Models;

class UpdatePlanDraftParamsCountriesItemCreditPackPricesItem implements \JsonSerializable
{
    public function __construct(
        public readonly string $creditPackId,
        public readonly ?int $price = null,
        public readonly mixed $followBase = null,
    ) {}

    public function jsonSerialize(): object
    {
        $values = [];
        $values["creditPackId"] = $this->creditPackId;
        if ($this->price !== null) {
            $values["price"] = $this->price;
        }
        if ($this->followBase !== null) {
            $values["followBase"] = $this->followBase;
        }
        return (object) $values;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            creditPackId: $data["credit_pack_id"],
            price: $data["price"] ?? null,
            followBase: $data["follow_base"] ?? null,
        );
    }
}
