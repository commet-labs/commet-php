<?php

declare(strict_types=1);

namespace Commet\Resources;

use Commet\Enums\SubscriptionStatus;
use Commet\HttpClient;
use Commet\Models\BalanceAdjustment;
use Commet\Models\BalanceTopup;
use Commet\Models\CreatedSubscription;
use Commet\Models\CreditGrant;
use Commet\Models\DeletedSubscriptionAddon;
use Commet\Models\PaymentMethodUpdateCheckout;
use Commet\Models\PlanChange;
use Commet\Models\PrepaidPeriodsCheckout;
use Commet\Models\PreviewChange;
use Commet\Models\ReactivatedSubscription;
use Commet\Models\RecoveryLink;
use Commet\Models\Subscription;
use Commet\Models\SubscriptionAddon;
use Commet\Models\SubscriptionAutoTopUp;
use Commet\Models\SubscriptionResume;
use Commet\Models\SubscriptionsListResult;

class SubscriptionsResource
{
    public function __construct(
        private readonly HttpClient $http,
    ) {}

    /**
     * Deactivate an add-on from a subscription.
     * @return DeletedSubscriptionAddon
     */
    public function deactivateAddon(
        string $id,
        string $addonId,
    ): DeletedSubscriptionAddon {
        $response = $this->http->delete(
            "/subscriptions/{$id}/addons/{$addonId}",
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid DeletedSubscriptionAddon response payload");
        }

        return DeletedSubscriptionAddon::fromArray($response->data);
    }

    /**
     * Activate an add-on on a subscription. Creates the activation invoice and charges a prorated amount for the current billing period; the add-on is active once the payment is confirmed. During a trial, a prorated amount below the currency's minimum charge is not charged: with a saved payment method the add-on is active at once, and the first charge after the trial bills it in full. Send successUrl to receive, when there is no saved payment method or it is declined, a checkout that charges the activation and saves the method. Rejected with 409 subscription_not_active when the subscription is not active or trialing, before anything is charged, and with 409 while the add-on is active or an activation of it is still processing. An add-on that the subscription's plan version does not sell is rejected with addon_unavailable.
     * @return SubscriptionAddon
     */
    public function activateAddon(
        string $id,
        string $addonId,
        ?string $successUrl = null,
        ?string $idempotencyKey = null,
    ): SubscriptionAddon {
        $response = $this->http->post(
            "/subscriptions/{$id}/addons",
            HttpClient::buildBody([
                "addon_id" => $addonId,
                "success_url" => $successUrl,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid SubscriptionAddon response payload");
        }

        return SubscriptionAddon::fromArray($response->data);
    }

    /**
     * Read whether the subscription tops up automatically with its saved payment method when its available credits or balance reach a threshold, with the top-ups used this period and the last failure.
     * @return SubscriptionAutoTopUp
     */
    public function getAutoTopUp(
        string $id,
    ): SubscriptionAutoTopUp {
        $response = $this->http->get(
            "/subscriptions/{$id}/auto-top-up",
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid SubscriptionAutoTopUp response payload");
        }

        return SubscriptionAutoTopUp::fromArray($response->data);
    }

    /**
     * Turn automatic top-ups on or off and set the threshold, the size of each top-up and the maximum top-ups per period. Send only the fields that change. On a credits plan each top-up buys `quantity` credits; on a balance plan it adds `amount` in minor units of the subscription currency. Each top-up is charged at the plan's volume price its size reaches, plus tax, and `threshold` is in the same minor units. Enabling requires a plan that sells credits or has balance top-ups on. The size must be at least the plan's minimum when auto top-up is enabled or when the size changes, so turning it off keeps working after the minimum rises. Saving it enabled resumes a paused auto top-up.
     * @return SubscriptionAutoTopUp
     */
    public function updateAutoTopUp(
        string $id,
        ?bool $enabled = null,
        ?int $threshold = null,
        ?int $quantity = null,
        ?int $amount = null,
        ?int $maxPerPeriod = null,
        ?string $idempotencyKey = null,
    ): SubscriptionAutoTopUp {
        $response = $this->http->patch(
            "/subscriptions/{$id}/auto-top-up",
            HttpClient::buildBody([
                "enabled" => $enabled,
                "threshold" => $threshold,
                "quantity" => $quantity,
                "amount" => $amount,
                "max_per_period" => $maxPerPeriod,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid SubscriptionAutoTopUp response payload");
        }

        return SubscriptionAutoTopUp::fromArray($response->data);
    }

    /**
     * Adjust a subscription's balance or credits by a signed amount. Positive adds, negative subtracts.
     * @return BalanceAdjustment
     */
    public function adjustBalance(
        string $id,
        int $amount,
        ?string $reason = null,
        ?string $type = null,
        ?string $idempotencyKey = null,
    ): BalanceAdjustment {
        $response = $this->http->post(
            "/subscriptions/{$id}/balance/adjust",
            HttpClient::buildBody([
                "amount" => $amount,
                "reason" => $reason,
                "type" => $type,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid BalanceAdjustment response payload");
        }

        return BalanceAdjustment::fromArray($response->data);
    }

    /**
     * Top up a balance subscription. Creates the top-up invoice and charges the customer's payment method for the amount, at the plan's volume price when the amount reaches one (the whole amount pays the highest volume price it reaches), plus tax. Once the payment is confirmed, adds the amount to the subscription's purchased balance (after paying back any overage owed on the plan balance), marks the invoice paid and emits `balance.topped_up`. Purchased balance is spent after the plan balance and is kept until the subscription ends. Send successUrl to receive, when there is no saved payment method or it is declined, a checkout that charges the top-up and saves the method. Rejected with 400 when the subscription is not on a balance plan, its plan has top-ups turned off, or the amount is below the effective minimum: the plan's minimum top-up in the subscription currency, raised to the currency's minimum charge.
     * @return BalanceTopup
     */
    public function topupBalance(
        string $id,
        int $amount,
        ?string $successUrl = null,
        ?string $idempotencyKey = null,
    ): BalanceTopup {
        $response = $this->http->post(
            "/subscriptions/{$id}/balance/topup",
            HttpClient::buildBody([
                "amount" => $amount,
                "success_url" => $successUrl,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid BalanceTopup response payload");
        }

        return BalanceTopup::fromArray($response->data);
    }

    /**
     * Cancel immediately or at period end and return the updated subscription. When the plan's group has a default free plan, a paid subscription moves to that plan instead of ending: now when `immediate` is true, otherwise at the end of the period or trial as a scheduled plan change that `POST /subscriptions/{id}/uncancel` undoes. An immediate cancellation also applies to a subscription already scheduled to end, and keeps the stored reason unless you send another. The move sends `subscription.plan_change_scheduled` and `subscription.plan_changed` with the `reason` as `cancelReason`, never `subscription.canceled`. Cancelling the default plan itself ends the subscription.
     * @return Subscription
     */
    public function cancel(
        string $id,
        ?string $reason = null,
        ?bool $immediate = null,
        ?string $idempotencyKey = null,
    ): Subscription {
        $response = $this->http->post(
            "/subscriptions/{$id}/cancel",
            HttpClient::buildBody([
                "reason" => $reason,
                "immediate" => $immediate,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Subscription response payload");
        }

        return Subscription::fromArray($response->data);
    }

    /**
     * Change plan or billing interval. effective chooses when a change between two paid plans applies, now or at the renewal, and allows any plan of your organization; without it the plans must be in the same plan group, whose order decides. An immediate change optionally applies an Offer by offerId or the Offer of a promoCode. Scheduled changes accept neither offerId nor promoCode. From a free plan, a promoCode opens the checkout with the code applied and counts its use when the checkout is paid; without offerId or promoCode, a destination price whose free trial requires no payment method starts that trial right away without checkout. During a trial without a payment method, an immediate change returns 409 no_payment_method; scheduled changes still apply. While a cancellation is scheduled every change returns 409 already_scheduled; uncancel the subscription first.
     * @return PlanChange
     */
    public function changePlan(
        string $id,
        ?string $newBillingInterval = null,
        ?string $successUrl = null,
        ?string $offerId = null,
        ?string $promoCode = null,
        ?int $customTrialDays = null,
        ?string $effective = null,
        ?string $newPlanId = null,
        ?string $planCode = null,
        ?string $planVersionId = null,
        ?string $idempotencyKey = null,
    ): PlanChange {
        $response = $this->http->post(
            "/subscriptions/{$id}/change-plan",
            HttpClient::buildBody([
                "new_billing_interval" => $newBillingInterval,
                "success_url" => $successUrl,
                "offer_id" => $offerId,
                "promo_code" => $promoCode,
                "custom_trial_days" => $customTrialDays,
                "effective" => $effective,
                "new_plan_id" => $newPlanId,
                "plan_code" => $planCode,
                "plan_version_id" => $planVersionId,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid PlanChange response payload");
        }

        return PlanChange::fromArray($response->data);
    }

    /**
     * Move a subscription to a newer published version of its plan, now or at the end of the period, without proration; an older version is rejected with version_not_newer, and a subscription on a running experiment moves only to a later version of that experiment. The subscription keeps its currency and its price: a destination that does not sell its currency is rejected with missing_regional_price unless currency asks to charge it in USD from its renewal, and one that does not sell the price it pays with price_not_found. A free version moves only to a free version and a paid one only to a paid one (validation_error). A subscription whose usage does not fit the destination, or with an active add-on the destination does not sell, is not moved either, and the error says why. Each change is recorded as a move of this one subscription in the plan's moves. Repeating the same request changes nothing; a new one replaces the pending move.
     * @return Subscription
     */
    public function changeVersion(
        string $id,
        string $planVersionId,
        string $effective,
        ?string $currency = null,
        ?string $idempotencyKey = null,
    ): Subscription {
        $response = $this->http->post(
            "/subscriptions/{$id}/change-version",
            HttpClient::buildBody([
                "plan_version_id" => $planVersionId,
                "effective" => $effective,
                "currency" => $currency,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Subscription response payload");
        }

        return Subscription::fromArray($response->data);
    }

    /**
     * Purchase a whole credit quantity at the subscription plan's price per credit and minimum. A quantity that reaches one of the plan's volume prices pays the highest one it reaches on every credit. Creates the purchase invoice, charges the saved payment method and adds the purchased credits once the payment is confirmed. Send successUrl to receive, when there is no saved payment method or it is declined, a checkout that charges the purchase and saves the method.
     * @return CreditGrant
     */
    public function purchaseCredits(
        string $id,
        ?string $creditPackId = null,
        ?int $quantity = null,
        ?string $successUrl = null,
        ?string $idempotencyKey = null,
    ): CreditGrant {
        $response = $this->http->post(
            "/subscriptions/{$id}/credits",
            HttpClient::buildBody([
                "credit_pack_id" => $creditPackId,
                "quantity" => $quantity,
                "success_url" => $successUrl,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid CreditGrant response payload");
        }

        return CreditGrant::fromArray($response->data);
    }

    /**
     * Move the end of a running trial to a later date. Nothing is charged until the new date: the first charge, or the move to the default plan when no payment method is saved, happens at the new trialEndsAt. Credits, balance and included usage keep refilling every month of the trial (every week on weekly plans) until the day it ends. Fires trial.extended.
     * @return Subscription
     */
    public function extendTrial(
        string $id,
        string $trialEndsAt,
        ?string $idempotencyKey = null,
    ): Subscription {
        $response = $this->http->post(
            "/subscriptions/{$id}/extend-trial",
            HttpClient::buildBody([
                "trial_ends_at" => $trialEndsAt,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Subscription response payload");
        }

        return Subscription::fromArray($response->data);
    }

    /**
     * Apply a direct Offer to a subscription. On a pending checkout it quotes or replaces the checkout discount, which starts after the plan price trial when there is one, and the existing checkout URL remains unchanged. On an active subscription it applies the Offer immediately with its discount phases starting at the next billing cycle; the call is rejected while another applied Offer still has active or upcoming discount phases.
     * @return Subscription
     */
    public function applyOffer(
        string $id,
        string $offerId,
        ?string $expiresAt = null,
        ?string $idempotencyKey = null,
    ): Subscription {
        $response = $this->http->put(
            "/subscriptions/{$id}/offer",
            HttpClient::buildBody([
                "offer_id" => $offerId,
                "expires_at" => $expiresAt,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Subscription response payload");
        }

        return Subscription::fromArray($response->data);
    }

    /**
     * Remove the quoted direct Offer from a subscription's pending payment checkout. The existing checkout URL remains unchanged and returns to its undiscounted price.
     * @return Subscription
     */
    public function removeOffer(
        string $id,
    ): Subscription {
        $response = $this->http->delete(
            "/subscriptions/{$id}/offer",
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Subscription response payload");
        }

        return Subscription::fromArray($response->data);
    }

    /**
     * Pause immediately or schedule a pause for the end of the current billing or trial period. Set durationDays to null for an indefinite pause.
     * @return Subscription
     */
    public function pause(
        string $id,
        string $mode,
        ?int $durationDays,
        ?string $idempotencyKey = null,
    ): Subscription {
        $response = $this->http->post(
            "/subscriptions/{$id}/pause",
            HttpClient::buildBody([
                "mode" => $mode,
            ]) + [
                "duration_days" => $durationDays,
            ],
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Subscription response payload");
        }

        return Subscription::fromArray($response->data);
    }

    /**
     * Change the duration of a scheduled or active pause. Set durationDays to null to make it indefinite.
     * @return Subscription
     */
    public function updatePause(
        string $id,
        ?int $durationDays,
        ?string $idempotencyKey = null,
    ): Subscription {
        $response = $this->http->patch(
            "/subscriptions/{$id}/pause",
            HttpClient::buildBody([

            ]) + [
                "duration_days" => $durationDays,
            ],
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Subscription response payload");
        }

        return Subscription::fromArray($response->data);
    }

    /**
     * Revoke a pause before it becomes effective. Active pauses must be resumed instead.
     * @return Subscription
     */
    public function revokePause(
        string $id,
    ): Subscription {
        $response = $this->http->delete(
            "/subscriptions/{$id}/pause",
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Subscription response payload");
        }

        return Subscription::fromArray($response->data);
    }

    /**
     * Creates a hosted checkout to update the payment method of an active, trialing or past_due subscription. Pending-payment subscriptions must use their payment checkout.
     * @return PaymentMethodUpdateCheckout
     */
    public function updatePaymentMethod(
        string $id,
        ?string $successUrl = null,
        ?string $idempotencyKey = null,
    ): PaymentMethodUpdateCheckout {
        $response = $this->http->post(
            "/subscriptions/{$id}/payment-method/update",
            HttpClient::buildBody([
                "success_url" => $successUrl,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid PaymentMethodUpdateCheckout response payload");
        }

        return PaymentMethodUpdateCheckout::fromArray($response->data);
    }

    /**
     * Creates a hosted checkout to pay billing periods of a recurring subscription in advance with any payment method. On an active subscription the paid periods start after the last paid period and replace any open prepaid-periods checkout. On a pending-payment subscription the first payment covers the requested periods and replaces its pending checkout. The billing interval does not change.
     * @return PrepaidPeriodsCheckout
     */
    public function createPrepaidPeriodsCheckout(
        string $id,
        int $periods,
        ?string $offerId = null,
        ?string $successUrl = null,
        ?string $idempotencyKey = null,
    ): PrepaidPeriodsCheckout {
        $response = $this->http->post(
            "/subscriptions/{$id}/prepaid-periods",
            HttpClient::buildBody([
                "periods" => $periods,
                "offer_id" => $offerId,
                "success_url" => $successUrl,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid PrepaidPeriodsCheckout response payload");
        }

        return PrepaidPeriodsCheckout::fromArray($response->data);
    }

    /**
     * Preview proration details for an immediate plan change without applying it. Free-to-paid changes are never scheduled and the change-plan endpoint returns hosted checkout for them, except a change without offerId or promoCode to a price whose free trial needs no payment method, for a customer who never had that plan: it starts the trial at once, so the preview reports nothing due today. A free-to-paid change with customTrialDays above 0 starts a trial too and also reports nothing due today. Between two paid plans, effective chooses: now previews the change whatever the plans and intervals are, and period_end is scheduled. Without it, interval direction takes precedence: a longer interval is immediate and a shorter interval is scheduled. When the interval is unchanged, a higher-sort-order plan is immediate and a lower-sort-order plan is scheduled. A paid-to-free change is always scheduled. Returns credit, charge, and net amount. Without effective, the target plan must belong to the same plan group as the current plan, otherwise a 400 with code `plans_not_in_same_group` is returned. A change between two free plans has nothing to prorate and returns a zero-amount estimate. Scheduled changes return a 400 with code `plan_change_scheduled`; apply those via the change-plan endpoint. While a cancellation is scheduled the preview returns 409 with code `already_scheduled`, as the change would; uncancel the subscription first. Pass offerId to quote the destination plan with an Offer, or promoCode to quote it with the Offer of a promo code validated with the checkout's rules.
     * @return PreviewChange
     */
    public function previewChange(
        string $id,
        ?string $billingInterval = null,
        ?string $offerId = null,
        ?string $promoCode = null,
        ?int $customTrialDays = null,
        ?string $effective = null,
        ?string $planId = null,
        ?string $planCode = null,
        ?string $planVersionId = null,
        ?string $idempotencyKey = null,
    ): PreviewChange {
        $response = $this->http->post(
            "/subscriptions/{$id}/preview-change",
            HttpClient::buildBody([
                "billing_interval" => $billingInterval,
                "offer_id" => $offerId,
                "promo_code" => $promoCode,
                "custom_trial_days" => $customTrialDays,
                "effective" => $effective,
                "plan_id" => $planId,
                "plan_code" => $planCode,
                "plan_version_id" => $planVersionId,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid PreviewChange response payload");
        }

        return PreviewChange::fromArray($response->data);
    }

    /**
     * Reactivates a subscription. A past_due subscription retries its outstanding renewal charge (recovering to active on success). A canceled subscription generates a fresh invoice, charges the saved card, and resets the billing period; when that invoice totals zero, for example under an Offer, it is marked paid without a charge and the subscription becomes active at once, still requiring a saved payment method. When the customer already has another open subscription, reactivating a canceled one is rejected with already_has_active_subscription and nothing is charged; a first payment left pending on another subscription is canceled instead, as creating a subscription does. On a successful charge the subscription becomes active; a declined charge returns an error with a recoveryUrl in the error details that can be sent to the customer to update their card. A past_due subscription without a payment method returns no_payment_method with the same recoveryUrl. A canceled subscription may apply an Offer by offerId; past-due recovery cannot.
     * @return ReactivatedSubscription
     */
    public function reactivate(
        string $id,
        ?string $offerId = null,
        ?string $idempotencyKey = null,
    ): ReactivatedSubscription {
        $response = $this->http->post(
            "/subscriptions/{$id}/reactivate",
            HttpClient::buildBody([
                "offer_id" => $offerId,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid ReactivatedSubscription response payload");
        }

        return ReactivatedSubscription::fromArray($response->data);
    }

    /**
     * Generates a hosted, signed recovery link that lets the customer pay the outstanding renewal charge for a past_due subscription. Unlike reactivate, which charges server-to-server, this returns a link the merchant can deliver through their own email, SMS, or dashboard. The link carries a self-contained signed token and stays payable while the subscription is past_due and the renewal is unpaid. If dunning cancels the subscription, the same link still collects that renewal and paying it reactivates the subscription; if the customer already has another open subscription, the link charges nothing.
     * @return RecoveryLink
     */
    public function createRecoveryLink(
        string $id,
        ?string $idempotencyKey = null,
    ): RecoveryLink {
        $response = $this->http->post(
            "/subscriptions/{$id}/recovery-links",
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid RecoveryLink response payload");
        }

        return RecoveryLink::fromArray($response->data);
    }

    /**
     * Resume a paused subscription. Immediate pauses continue the preserved period without a charge. Period-end pauses charge a new period before access is restored.
     * @return SubscriptionResume
     */
    public function resume(
        string $id,
        ?string $idempotencyKey = null,
    ): SubscriptionResume {
        $response = $this->http->post(
            "/subscriptions/{$id}/resume",
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid SubscriptionResume response payload");
        }

        return SubscriptionResume::fromArray($response->data);
    }

    /**
     * Get a subscription by its public ID, regardless of status (including pending_payment and past_due).
     * @return Subscription
     */
    public function get(
        string $id,
    ): Subscription {
        $response = $this->http->get(
            "/subscriptions/{$id}",
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Subscription response payload");
        }

        return Subscription::fromArray($response->data);
    }

    /**
     * Revoke the plan or interval change scheduled for the end of the period, so the subscription stays on its current plan. Returns the updated subscription.
     * @return Subscription
     */
    public function revokeScheduledPlanChange(
        string $id,
    ): Subscription {
        $response = $this->http->delete(
            "/subscriptions/{$id}/scheduled-plan-change",
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Subscription response payload");
        }

        return Subscription::fromArray($response->data);
    }

    /**
     * Cancel the move to another plan version pending for the next renewal, so the subscription stays on its version, and send subscription.version_change_canceled with reason canceled_by_merchant. A move made now has nothing pending to revoke. With nothing pending it changes nothing. Returns the subscription.
     * @return Subscription
     */
    public function revokeScheduledVersionChange(
        string $id,
    ): Subscription {
        $response = $this->http->delete(
            "/subscriptions/{$id}/scheduled-version-change",
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Subscription response payload");
        }

        return Subscription::fromArray($response->data);
    }

    /**
     * Revert a scheduled cancellation and return the updated subscription. Only works before cancellation takes effect. When the cancellation scheduled a move to the group's default plan instead, it reverts that move: the subscription keeps its plan and renews normally.
     * @return Subscription
     */
    public function uncancel(
        string $id,
        ?string $idempotencyKey = null,
    ): Subscription {
        $response = $this->http->post(
            "/subscriptions/{$id}/uncancel",
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Subscription response payload");
        }

        return Subscription::fromArray($response->data);
    }

    /**
     * Get the active subscription for a customer. Returns null if none.
     * @return Subscription|null
     */
    public function getActive(
        string $customerId,
    ): ?Subscription {
        $response = $this->http->get(
            "/subscriptions/active",
            HttpClient::buildBody([
                "customer_id" => $customerId,
            ]),
        );

        if ($response->data === null) {
            return null;
        }

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid Subscription response payload");
        }

        return Subscription::fromArray($response->data);
    }

    /**
     * List subscriptions, newest first. Filter by customer ID, status or plan version. Send `limit` or `cursor` to receive them in pages and follow `nextCursor` while `hasMore` is true; without them the response holds every matching subscription, up to 80,000.
     * @return SubscriptionsListResult
     */
    public function list(
        ?string $cursor = null,
        ?int $limit = null,
        ?string $customerId = null,
        ?SubscriptionStatus $status = null,
        ?string $planVersionId = null,
    ): SubscriptionsListResult {
        $response = $this->http->get(
            "/subscriptions",
            HttpClient::buildBody([
                "cursor" => $cursor,
                "limit" => $limit,
                "customer_id" => $customerId,
                "status" => $status?->value,
                "plan_version_id" => $planVersionId,
            ]),
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid SubscriptionsListResult response payload");
        }

        return SubscriptionsListResult::fromArray($response->data);
    }

    /**
     * Create a subscription for a customer. Commet selects the default price when priceId is omitted. The subscription starts at the base USD price; country pricing is resolved from the buyer's request country when the checkout opens. Without an offer override, Commet applies the price's automatic introductory Offer. Pass offerId to apply an active compatible Offer directly, or cardPromotionId to preselect a card-eligible Promotional Offer for the initial checkout when card promotions are enabled for the organization. For the initial checkout, provider accepts either a processor name or an exact payment connection ID. When the price's free trial requires no payment method, the subscription starts trialing right away with no checkout (checkoutUrl null, hasPaymentMethod false); it cannot be combined with offerId, promoCode, cardPromotionId, provider or paymentMethodTypes, and an organization that cannot charge yet receives 403. When the customer already has a past_due subscription, the 409 error details carry its subscriptionId, its status and, while its renewal is unpaid, a recoveryUrl where the customer can pay it.
     * @param array<string, int>|null $initialSeats
     * @param string[]|null $paymentMethodTypes
     * @return CreatedSubscription
     */
    public function create(
        string $customerId,
        ?string $billingInterval = null,
        ?string $priceId = null,
        ?array $initialSeats = null,
        ?string $provider = null,
        ?array $paymentMethodTypes = null,
        ?string $name = null,
        ?string $startDate = null,
        ?string $successUrl = null,
        ?int $prepaidPeriods = null,
        ?bool $cancelAtPeriodEnd = null,
        ?string $planVersionId = null,
        ?string $offerId = null,
        ?string $promoCode = null,
        ?int $customTrialDays = null,
        ?bool $skipTrial = null,
        ?string $cardPromotionId = null,
        ?string $planId = null,
        ?string $planCode = null,
        ?string $idempotencyKey = null,
    ): CreatedSubscription {
        $response = $this->http->post(
            "/subscriptions",
            HttpClient::buildBody([
                "customer_id" => $customerId,
                "billing_interval" => $billingInterval,
                "price_id" => $priceId,
                "initial_seats" => $initialSeats,
                "provider" => $provider,
                "payment_method_types" => $paymentMethodTypes,
                "name" => $name,
                "start_date" => $startDate,
                "success_url" => $successUrl,
                "prepaid_periods" => $prepaidPeriods,
                "cancel_at_period_end" => $cancelAtPeriodEnd,
                "plan_version_id" => $planVersionId,
                "offer_id" => $offerId,
                "promo_code" => $promoCode,
                "custom_trial_days" => $customTrialDays,
                "skip_trial" => $skipTrial,
                "card_promotion_id" => $cardPromotionId,
                "plan_id" => $planId,
                "plan_code" => $planCode,
            ]),
            idempotencyKey: $idempotencyKey,
        );

        if (!is_array($response->data)) {
            throw new \UnexpectedValueException("Invalid CreatedSubscription response payload");
        }

        return CreatedSubscription::fromArray($response->data);
    }
}
