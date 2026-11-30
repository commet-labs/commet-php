<?php

declare(strict_types=1);

namespace Commet\Models;

class UpdatePlanDraftParamsCountriesItemPricesItem implements \JsonSerializable
{
    public function __construct(
        public readonly string $billingInterval,
        public readonly ?int $price = null,
        public readonly ?int $includedBalance = null,
        public readonly mixed $followBase = null,
    ) {}

    public function jsonSerialize(): object
    {
        $values = [];
        $values["billingInterval"] = $this->billingInterval;
        if ($this->price !== null) {
            $values["price"] = $this->price;
        }
        if ($this->includedBalance !== null) {
            $values["includedBalance"] = $this->includedBalance;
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
            billingInterval: $data["billing_interval"],
            price: $data["price"] ?? null,
            includedBalance: $data["included_balance"] ?? null,
            followBase: $data["follow_base"] ?? null,
        );
    }
}
