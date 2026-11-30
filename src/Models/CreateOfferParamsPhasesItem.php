<?php

declare(strict_types=1);

namespace Commet\Models;

class CreateOfferParamsPhasesItem implements \JsonSerializable
{
    public function __construct(
        public readonly string $type,
        public readonly ?int $durationCycles = null,
        public readonly ?string $durationInterval = null,
        public readonly ?int $percentage = null,
        /** @var CreateOfferParamsPhasesItemAmountsItem[]|null */
        public readonly ?array $amounts = null,
        /** @var CreateOfferParamsPhasesItemPricesItem[]|null */
        public readonly ?array $prices = null,
    ) {}

    public function jsonSerialize(): object
    {
        $values = [];
        $values["type"] = $this->type;
        $values["durationCycles"] = $this->durationCycles;
        if ($this->durationInterval !== null) {
            $values["durationInterval"] = $this->durationInterval;
        }
        if ($this->percentage !== null) {
            $values["percentage"] = $this->percentage;
        }
        if ($this->amounts !== null) {
            $values["amounts"] = $this->amounts;
        }
        if ($this->prices !== null) {
            $values["prices"] = $this->prices;
        }
        return (object) $values;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            type: $data["type"],
            durationCycles: $data["duration_cycles"] ?? null,
            durationInterval: $data["duration_interval"] ?? null,
            percentage: $data["percentage"] ?? null,
            amounts: isset($data["amounts"]) ? array_map(fn(array $item) => CreateOfferParamsPhasesItemAmountsItem::fromArray($item), $data["amounts"]) : null,
            prices: isset($data["prices"]) ? array_map(fn(array $item) => CreateOfferParamsPhasesItemPricesItem::fromArray($item), $data["prices"]) : null,
        );
    }
}
