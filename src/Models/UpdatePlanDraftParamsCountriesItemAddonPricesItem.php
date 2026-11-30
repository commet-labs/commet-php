<?php

declare(strict_types=1);

namespace Commet\Models;

class UpdatePlanDraftParamsCountriesItemAddonPricesItem implements \JsonSerializable
{
    public function __construct(
        public readonly string $addonId,
        public readonly ?int $price = null,
        public readonly mixed $followBase = null,
    ) {}

    public function jsonSerialize(): object
    {
        $values = [];
        $values["addonId"] = $this->addonId;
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
            addonId: $data["addon_id"],
            price: $data["price"] ?? null,
            followBase: $data["follow_base"] ?? null,
        );
    }
}
