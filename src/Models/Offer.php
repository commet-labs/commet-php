<?php

declare(strict_types=1);

namespace Commet\Models;

class Offer implements \JsonSerializable
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        /** @var OfferPhasesItem[] */
        public readonly array $phases,
        /** @var array<string, mixed> */
        public readonly array $metadata,
        public readonly bool $active,
        /** @var string[] */
        public readonly array $planIds,
        public readonly ManagedBy $managedBy,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly string $object,
        public readonly bool $livemode,
        public readonly ?string $startsAt = null,
        public readonly ?string $endsAt = null,
        public readonly ?string $billingInterval = null,
    ) {}

    public function jsonSerialize(): object
    {
        $values = [];
        $values["id"] = $this->id;
        $values["name"] = $this->name;
        $values["phases"] = $this->phases;
        $values["metadata"] = $this->metadata;
        $values["startsAt"] = $this->startsAt;
        $values["endsAt"] = $this->endsAt;
        $values["active"] = $this->active;
        $values["planIds"] = $this->planIds;
        $values["billingInterval"] = $this->billingInterval;
        $values["managedBy"] = $this->managedBy;
        $values["createdAt"] = $this->createdAt;
        $values["updatedAt"] = $this->updatedAt;
        $values["object"] = $this->object;
        $values["livemode"] = $this->livemode;
        return (object) $values;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data["id"],
            name: $data["name"],
            phases: array_map(fn(array $item) => OfferPhasesItem::fromArray($item), $data["phases"]),
            metadata: $data["metadata"],
            active: $data["active"],
            planIds: $data["plan_ids"],
            managedBy: ManagedBy::fromArray($data["managed_by"]),
            createdAt: $data["created_at"],
            updatedAt: $data["updated_at"],
            object: $data["object"],
            livemode: $data["livemode"],
            startsAt: $data["starts_at"] ?? null,
            endsAt: $data["ends_at"] ?? null,
            billingInterval: $data["billing_interval"] ?? null,
        );
    }
}
