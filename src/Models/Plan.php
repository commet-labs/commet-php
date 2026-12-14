<?php

declare(strict_types=1);

namespace Commet\Models;

use Commet\Enums\ConsumptionModel;

class Plan implements \JsonSerializable
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $code,
        public readonly bool $isPublic,
        public readonly bool $isDefault,
        public readonly bool $isFree,
        public readonly int $sortOrder,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        /** @var PlanFeaturesItem[] */
        public readonly array $features,
        /** @var PlanPricesItem[] */
        public readonly array $prices,
        /** @var PlanExchangeRatesItem[] */
        public readonly array $exchangeRates,
        /** @var PlanCountriesItem[] */
        public readonly array $countries,
        public readonly string $object,
        public readonly bool $livemode,
        public readonly ?string $description = null,
        public readonly ConsumptionModel|string|null $consumptionModel = null,
        public readonly ?bool $blockOnExhaustion = null,
        public readonly ?PlanUnusedPlanCredits $unusedPlanCredits = null,
        public readonly ?bool $unlimitedPlanCredits = null,
        public readonly ?PlanPlanCreditLimit $planCreditLimit = null,
        public readonly ?PlanUnusedPlanBalance $unusedPlanBalance = null,
        public readonly ?bool $unlimitedPlanBalance = null,
        public readonly ?PlanPlanBalanceLimit $planBalanceLimit = null,
        public readonly ?PlanPurchaseExpiry $purchaseExpiry = null,
        public readonly ?string $planGroupId = null,
        /** @var array<string, mixed>|null */
        public readonly ?array $metadata = null,
    ) {}

    public function jsonSerialize(): object
    {
        $values = [];
        $values["id"] = $this->id;
        $values["name"] = $this->name;
        $values["code"] = $this->code;
        $values["description"] = $this->description;
        $values["consumptionModel"] = $this->consumptionModel;
        $values["isPublic"] = $this->isPublic;
        $values["isDefault"] = $this->isDefault;
        $values["isFree"] = $this->isFree;
        $values["blockOnExhaustion"] = $this->blockOnExhaustion;
        $values["unusedPlanCredits"] = $this->unusedPlanCredits;
        $values["unlimitedPlanCredits"] = $this->unlimitedPlanCredits;
        $values["planCreditLimit"] = $this->planCreditLimit;
        $values["unusedPlanBalance"] = $this->unusedPlanBalance;
        $values["unlimitedPlanBalance"] = $this->unlimitedPlanBalance;
        $values["planBalanceLimit"] = $this->planBalanceLimit;
        $values["purchaseExpiry"] = $this->purchaseExpiry;
        $values["sortOrder"] = $this->sortOrder;
        $values["planGroupId"] = $this->planGroupId;
        $values["metadata"] = $this->metadata;
        $values["createdAt"] = $this->createdAt;
        $values["updatedAt"] = $this->updatedAt;
        $values["features"] = $this->features;
        $values["prices"] = $this->prices;
        $values["exchangeRates"] = $this->exchangeRates;
        $values["countries"] = $this->countries;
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
            code: $data["code"],
            isPublic: $data["is_public"],
            isDefault: $data["is_default"],
            isFree: $data["is_free"],
            sortOrder: $data["sort_order"],
            createdAt: $data["created_at"],
            updatedAt: $data["updated_at"],
            features: array_map(fn(array $item) => PlanFeaturesItem::fromArray($item), $data["features"]),
            prices: array_map(fn(array $item) => PlanPricesItem::fromArray($item), $data["prices"]),
            exchangeRates: array_map(fn(array $item) => PlanExchangeRatesItem::fromArray($item), $data["exchange_rates"]),
            countries: array_map(fn(array $item) => PlanCountriesItem::fromArray($item), $data["countries"]),
            object: $data["object"],
            livemode: $data["livemode"],
            description: $data["description"] ?? null,
            consumptionModel: isset($data["consumption_model"]) ? ConsumptionModel::tryFrom($data["consumption_model"]) ?? $data["consumption_model"] : null,
            blockOnExhaustion: $data["block_on_exhaustion"] ?? null,
            unusedPlanCredits: isset($data["unused_plan_credits"]) ? PlanUnusedPlanCredits::fromArray($data["unused_plan_credits"]) : null,
            unlimitedPlanCredits: $data["unlimited_plan_credits"] ?? null,
            planCreditLimit: isset($data["plan_credit_limit"]) ? PlanPlanCreditLimit::fromArray($data["plan_credit_limit"]) : null,
            unusedPlanBalance: isset($data["unused_plan_balance"]) ? PlanUnusedPlanBalance::fromArray($data["unused_plan_balance"]) : null,
            unlimitedPlanBalance: $data["unlimited_plan_balance"] ?? null,
            planBalanceLimit: isset($data["plan_balance_limit"]) ? PlanPlanBalanceLimit::fromArray($data["plan_balance_limit"]) : null,
            purchaseExpiry: isset($data["purchase_expiry"]) ? PlanPurchaseExpiry::fromArray($data["purchase_expiry"]) : null,
            planGroupId: $data["plan_group_id"] ?? null,
            metadata: $data["metadata"] ?? null,
        );
    }
}
