# Changelog

## 9.21.0

- `subscriptions->changePlan` and `subscriptions->previewChange` accept `effective` (`'now'` or `'period_end'`) on a change between paid plans. With it, the new plan can be any paid plan of the organization, inside or outside the subscription's plan group. Without it, the plan group's order and the billing interval decide as before.
- `PreviewChange` returns `currentPlanOverage` and `newPlanExtraSeats` when `effective` is `'now'`, and `estimatedTotal` includes them.
- `offers->update` returns `409 offer_terms_locked` when it changes the phases, prices or durations of an Offer that a checkout or subscription already used.
- `subscriptions->cancel` with `immediate: true` also ends a subscription already scheduled to cancel.
- The bundled docs match the current documentation.

## 9.20.0

- `subscriptions->changePlan` and `subscriptions->previewChange` accept `customTrialDays` (0 to 730) on a change from a free plan to a paid plan. It replaces the price's trial; when that trial needs a payment method, the response's `checkoutUrl` saves one with nothing charged and the trial starts then.
- `customers->create` and `customers->createBatch` with the `externalId` of a deleted customer create a new customer. The `customer_deleted` error code is retired.
- The bundled docs match the current documentation.

## 9.19.0

- A running trial can be extended: `subscriptions->extendTrial` with `$trialEndsAt` moves its end to a later date, at most 730 days from now. Nothing is charged until the new date.
- New webhook event `trial.extended` (`WebhookEventType::TRIAL_EXTENDED`), with `TrialExtendedData` and `asTrialExtended()`.
- Removed: the `payout.available` webhook event, with `WebhookEventType::PAYOUT_AVAILABLE`, `PayoutAvailableData` and `asPayoutAvailable()`. The event was never sent.
- The bundled docs match the current documentation.

## 9.18.0

- Markets and price variants are retired. `markets->get`, `list`, `create`, `update` and `delete` are deprecated: `list` returns an empty list, `get` returns 404, and `create`, `update` and `delete` send no body and return 410. `create` and `update` take only the idempotency key.
- `marketPrices` and `inheritsFromPriceId` on `plans->addPrice` and `plans->updatePrice` are deprecated. Plan prices return `inheritsFromPriceId` null and an empty `marketPrices`.
- `CreateApiKeyParamsPermissions` takes `$marketGroup` as its last parameter, after `$creditPack`.
- The bundled docs match the current documentation.

## 9.17.0

- Purchased credits and loaded balance can expire a number of months after each purchase. `plans->create`, `plans->update` and `plans->updateDraft` (`rules.purchaseExpiry`) take `purchaseExpiry` with `count`, from 1 to 120, and `interval` `'month'`. `Plan` returns `purchaseExpiry`, null when purchases never expire.
- `Subscription` returns `credits->nextExpiration` and `balance->nextExpiration`: the purchased `amount` that expires next and its `expiresAt`, or null when nothing purchased has an expiry date.
- New webhook events `credits.purchase_expired` and `balance.purchase_expired`, with `CreditsPurchaseExpiredData` and `BalancePurchaseExpiredData`.
- The bundled docs match the current documentation.

## 9.16.0

- Credit packs are retired. Customers buy credits by quantity at the plan's price per credit: `subscriptions->purchaseCredits` with `quantity`. A purchase with `creditPackId` is rejected with `credit_pack_not_found` and charges nothing.
- `creditPacks->list`, `creditPacks->create`, `creditPacks->update` and `creditPacks->delete` are deprecated. `list` always returns an empty list. `create`, `update` and `delete` no longer take pack fields, return `null`, and the API answers them with `410 endpoint_deprecated`.
- Removed: the `Models\CreditPack` class. `create` and `update` take only `$idempotencyKey` (and `update` the id): named pack arguments fail with an `Error`, and those calls already fail at the API.
- The `credit_pack_unavailable` error no longer exists.
- Plans return an empty `creditPacks` list for every country, `plans->updateDraft` only accepts an empty `creditPackPrices`, and the `credits.purchased` webhook's `creditPackName` reads `Credit purchase`.
- The `CreateApiKeyParamsPermissions` constructor takes `$creditPack` last, after `$apiKey`. Named arguments are unaffected; code that passes the permissions positionally must move `$creditPack` to the end, or each permission from `$offer` on lands on the wrong resource.
- The bundled docs match the current documentation.

## 9.15.0

- `usage->check` and `featureAccess->get` answer for Commet when it does not answer: after the client's retries, a 5xx, a timeout or a network error returns `UsageCheckFallback` or `FeatureAccessFallback` (they extend `UsageCheck` and `FeatureAccess`), with `allowed` and `fallback` set to true plus the feature code (and the quantity) you sent, instead of throwing. A 4xx still throws.
- `plans->updateDraft` accepts volume prices: `creditPurchaseTiers` for credit purchases and `topUpTiers` for balance top-ups.
- Payment methods include `PaymentMethod::Nequi`, accepted in `paymentMethodTypes` when creating a subscription.
- A usage check on an unlimited metered feature returns a null `remaining`.
- New error `service_unavailable` (503 with `Retry-After`) while Commet cannot reach its database; the client retries it like other 503s.
- `WebhookEvent` carries `id`, the stable event id (`whev_…`) that stays the same on every delivery of an event, so deduplicate on it. It is also sent as the `X-Commet-Event-Id` header. The constructor takes `$id` first; `WebhookEvent::fromArray` reads it from the payload.
- Removed classes that no method returned or accepted, left over from earlier API versions: `Enums\DiscountType`, `Enums\UsageCheckDenialReason`, `Models\FeatureLookup`, `Models\UsageCheckResult`, `Models\UsageEventProperty` and `Models\WebhookEndpoint`.
- The bundled docs match the current documentation.

## 9.14.0

- Point the client at another Commet host with the `baseUrl` option or the `COMMET_BASE_URL` environment variable (the option wins; production is the default).

## 9.13.0

- Every request takes one flat type. The `Variant` request types for offer phases, unused plan credits and balance, and plan draft prices are replaced by one type each: `CreateOfferParamsPhasesItem`, `UpdateOfferParamsPhasesItem`, `CreatePlanParamsUnusedPlanCredits`, `CreatePlanParamsUnusedPlanBalance`, `UpdatePlanParamsUnusedPlanCredits`, `UpdatePlanParamsUnusedPlanBalance`, `UpdatePlanDraftParamsCountriesItemPricesItem`, `UpdatePlanDraftParamsCountriesItemAddonPricesItem` and `UpdatePlanDraftParamsCountriesItemCreditPackPricesItem`. Field descriptions say which fields are required together or cannot be combined, and the API rejects an invalid combination with a message that names the fields.
- Wherever a plan or feature ID is accepted (`planId`, `planIds`, `featureId`), its code works too. `promoCodes->get` also accepts the code customers enter, in any letter case.
- `subscriptions->changePlan` and `subscriptions->previewChange` accept `planCode` (a plan code, or `<plan code>:<experiment code>` for a running experiment's latest version) and `planVersionId`.
- Offers accept and return `planIds` and `billingInterval` to limit the plans and billing interval they apply to.
- `subscriptions->list` accepts `limit` and `cursor`.
- The `subscription.plan_changed` and `subscription.plan_change_scheduled` webhook payloads carry `cancelReason`.
- `subscriptions->purchaseCredits`, `subscriptions->topupBalance` and `subscriptions->activateAddon` also return `requires_checkout` when `successUrl` was sent and the saved payment method was declined.

## 9.12.0

- `subscriptions->purchaseCredits`, `subscriptions->topupBalance` and `subscriptions->activateAddon` accept `successUrl`. When the subscription has no saved payment method, they return the status `requires_checkout` with a `checkoutUrl` where the customer pays and saves the method in one step.
- `subscriptions->changePlan` can return the outcome `processing` while its charge is being confirmed.
- Payment methods include `apple_pay` and `link`.

## 9.11.0

- Plans can give unlimited plan credits or plan balance. `plans->create` and `plans->update` accept `unlimitedPlanCredits` and `unlimitedPlanBalance`, draft rules accept them too, and plans return them. Subscriptions, usage checks, usage events and feature access return `unlimited`, and omit the plan and total amounts when it is true.
- Credit purchases, balance top-ups and add-on activations return a `status`: `processing` when the payment method confirms later, and the credits, balance or add-on arrive once it is confirmed.
- Transactions return `amountRefunded`, and `transactions->refund` accepts `amount` for a partial refund.
- A version move can charge a subscriber in USD: `subscriptions->changeVersion`, `plans->createMove`, `plans->publishDraft` and `plans->archiveExperiment` accept `currency`, and the scheduled version change returns it. New errors `currency_held_by_payment_method`, `currency_held_by_customer_credit`, `currency_held_by_balance_plan`, `currency_held_by_fixed_amount_discount`, `currency_held_by_prepaid_period` and `currency_held_by_scheduled_pause`.
- `customers->createBatch` accepts `businessTaxId` for each customer.
- `invoices->updateStatus` is deprecated and no longer takes a status: the API no longer changes the invoice, which is paid when its charge settles.
- A method whose body parameters are all optional, called without any, sends an empty JSON object instead of an empty array, which the API rejected.

## 9.10.0

- Plans have versions. Editing a plan publishes a new version, and existing subscriptions stay on theirs until moved. `plans->listVersions`, `plans->getVersion`, `plans->compareVersions` and `plans->createVersion` read and publish versions; `plans->createDraft`, `plans->updateDraft`, `plans->publishDraft` and the other draft methods prepare one; `plans->createExperiment`, `plans->makeExperimentCurrent`, `plans->archiveExperiment` and the other experiment methods sell a version through its own code; `plans->createMove`, `plans->cancelMove` and the other move methods move subscribers to a newer version; `plans->listSubscribersNeedingAChange` and `plans->keepSubscriberOnVersion` handle the subscribers that do not fit it.
- `subscriptions->changeVersion` moves one subscription to a newer version of its plan, now or at the end of the period, and `subscriptions->revokeScheduledVersionChange` cancels a pending move. Subscriptions return `planVersion` and `scheduledVersionChange`.
- `subscriptions->create` accepts `planVersionId`, and `planCode` as `<plan code>:<experiment code>` to sell an experiment. `subscriptions->list` filters by `planVersionId`.
- Plans return `countries`. `addons->create`, `addons->update`, `creditPacks->create` and `creditPacks->update` accept `planIds`, and add-ons and credit packs return them. `subscriptions->previewChange` returns `deactivatedAddons`.
- New webhook events `subscription.version_changed` and `subscription.version_change_canceled`.
- New errors `plan_version_not_found`, `plan_experiment_not_found`, `subscribers_do_not_fit`, `version_not_newer`, `addon_unavailable` and `credit_pack_unavailable`.

## 9.9.0

- Subscriptions on a balance plan split their balance in two parts: the plan balance (spent first, replaced or rolled over at each reset) and the purchased balance (top-ups and manual adjustments, kept until the subscription ends), plus the total. Credits subscriptions add their plan credits and total. The existing remaining amount keeps its meaning.
- `plans->create` and `plans->update` accept `unusedPlanBalance` (expire or roll over up to a maximum plan balance) and `planBalanceLimit` (the most plan balance spent per day or week), and `plans->update` accepts `blockOnExhaustion` to turn overage on or off. Plans return both settings.
- `subscriptions->updateAutoTopUp` accepts `amount` for balance plans and `subscriptions->getAutoTopUp` returns it, so balance subscriptions top up automatically; `amount_below_minimum` is a new failure reason.
- Usage checks, usage events and the `customer.state_changed` balance add the plan balance limit window and the plan, purchased and total balance parts.
- New webhook events `balance.granted`, `balance.expired` and `payment_method.detached`.
- `customers->create` and `customers->update` accept `businessTaxId`, and customers return it.
- `subscriptions->create` accepts `paymentMethodTypes` to limit the payment methods its initial checkout offers.

## 9.8.0

- `subscriptions->purchaseCredits` buys a chosen `quantity` of credits at the plan's price, besides a `creditPackId`.
- `subscriptions->getAutoTopUp` and `subscriptions->updateAutoTopUp` read and configure automatic credit purchases.
- `subscriptions->changePlan` and `subscriptions->previewChange` accept `promoCode`, as an alternative to `offerId`.
- `subscriptions->revokeScheduledPlanChange` keeps a subscription on its current plan by revoking the change scheduled for the end of the period.
- `customers->create` and `customers->createBatch` accept `planGroupId`, so a customer starts on that plan group's starting plan.
- `plans->create` and `plans->update` accept `unusedPlanCredits`, `planCreditLimit` and `isDefault`, and plan prices accept `trialRequiresPaymentMethod`.
- `promoCodes->create` and `promoCodes->update` accept `firstPurchaseOnly`.
- Creating a subscription accepts a custom trial length or skipping the trial together with an Offer.
- Responses add whether a subscription has a payment method, which integration manages an Offer or promo code, whether a promo code is limited to a first purchase, the unused plan credit and plan credit limit settings of plans, and the plan credit limit window of usage checks and events.
- Creating or updating an Offer no longer accepts a `free_trial` phase, which the API already rejects; trials belong to plan prices. The generated offer phase variants are renumbered: `CreateOfferParamsPhasesItemVariant1`, `Variant2` and `Variant3` are now the percentage, amount-off and fixed-price phases, and the same applies to `UpdateOfferParamsPhasesItem` and `OfferPhasesItem`.

## 9.7.0

- Add paying billing periods in advance: create a prepaid-periods checkout for a subscription, and set `prepaidPeriods` and `cancelAtPeriodEnd` when creating one.
- Support the `prepayment` invoice type and payment reason, the `prepaid_period` invoice line type, and the `google_pay` and `smartpix` payment methods.

## 9.6.0

- Add the `semiannual` billing interval.

## 9.5.0

- Read responses and webhooks that contain enum values added after this SDK version instead of failing. Known values are still enum cases; unknown values are kept as the raw string, so enum properties are typed `Enum|string`.
- Install the webhooks contract (`docs/webhooks.openapi.json`) with the SDK documentation in place of per-event pages, and refresh the documentation from commet.co/docs.

## 9.4.0

- Add subscription pause, pause updates, pause revocation, resume, and their lifecycle webhooks, including indefinite pauses.
- Support restricted API keys and permission-scoped key creation.
- Expose payment context, payment methods, and subscription payment methods from API `2026-08-27`.
- Refresh the installed API documentation to match the released contract.

## 9.3.0

- Align currency inputs and active-subscription Offer behavior with the current API contract.
- Install the complete version-matched Commet documentation with the SDK package.

## 9.2.0

- Add customer credits and Plan Grant management, including effective versus base feature access and Plan Grant lifecycle webhooks.
- Add pending-checkout Offer application, card-promotion selection, exact payment-connection routing, and provider details on payment recovery webhooks.
- Expose durable test-clock runs and latest-run state.
- Align deprecated payout verification and manual test-clock billing methods with their current no-payload contracts.
- Preserve exact server request IDs on API errors and never fabricate correlation IDs locally.

## 9.0.0

- Pin requests to API `2026-07-31`.
- Replace pricing Market Groups with the top-level Markets resource.
- Make Offers independent from purposes and plan-price associations.
- Expose target-aware Offer Applications on subscriptions.

## 8.0.1

- Document Offers, reusable pricing Market Groups, and selectable price variants.
- Clarify plan-change preview behavior for plan sort order and billing intervals.

## 8.0.0

- Add pricing markets and selectable price variants, including market groups and explicit price selection.
- Add Promotional Offers and the current usage check, track, and set operations.
- Add webhook endpoint management while preserving signature verification and event dispatch helpers.
- Return typed resources and list envelopes directly from API methods.
- Align subscription, feature access, invoice, payout, seat, and transaction types with API v8.
- Rename legacy request fields to their v8 replacements, including `featureCode` and `offerId`.
