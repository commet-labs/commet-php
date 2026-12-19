# Customers

API version: `2026-08-27`

## revokeCredit

`$commet->customers->revokeCredit(...)`

`POST /customers/{id}/credits/{creditId}/revoke` · operation `revoke-customer-credit`

Revoke the unallocated remainder of a customer credit grant. Applied invoice history is unchanged.

### Parameters

- `id` (`string`, required)
- `creditId` (`string`, required)

### Request options

- `idempotencyKey` (`string`, optional) — Unique key used to safely retry this write for 24 hours without applying it twice.

### Returns

`CustomerCreditRevocation`

## listCredits

`$commet->customers->listCredits(...)`

`GET /customers/{id}/credits` · operation `list-customer-credits`

List currency-specific invoice credit grants and their remaining balances for a customer.

### Parameters

- `id` (`string`, required)

### Returns

`CustomersListCreditsResult`

## createCredit

`$commet->customers->createCredit(...)`

`POST /customers/{id}/credits` · operation `create-customer-credit`

Grant monetary credit in one currency. Credit is applied FIFO before tax to eligible recurring invoices.

### Parameters

- `id` (`string`, required)
- `amount` (`int`, required) — Amount in the currency's smallest unit.
- `currency` (`string`, required)
- `reason` (`string`, required)
- `expiresAt` (`string | null`, optional)

### Request options

- `idempotencyKey` (`string`, optional) — Unique key used to safely retry this write for 24 hours without applying it twice.

### Returns

`CustomerCredit`

## revokePlanGrant

`$commet->customers->revokePlanGrant(...)`

`POST /customers/{id}/plan-grants/{grantId}/revoke` · operation `revoke-plan-grant`

End expanded access immediately and restore the base plan's limits. The subscription, billing cycle, invoices, and payment state remain unchanged.

### Parameters

- `id` (`string`, required)
- `grantId` (`string`, required)
- `reason` (`string`, required)

### Request options

- `idempotencyKey` (`string`, optional) — Unique key used to safely retry this write for 24 hours without applying it twice.

### Returns

`PlanGrant`

## updatePlanGrant

`$commet->customers->updatePlanGrant(...)`

`PATCH /customers/{id}/plan-grants/{grantId}` · operation `update-plan-grant`

Keep the overlay for a number of the subscription's existing billing cycles, set an exact deadline, or leave it active until revoked. The billing anchor is never reset.

### Parameters

- `id` (`string`, required)
- `grantId` (`string`, required)
- `duration` (`string`, required)
- `reason` (`string`, required)
- `durationCycles` (`int`, optional) — Required when `duration` is `cycles`. Ignored when `duration` is `until_date` or `until_revoked`.
- `expiresAt` (`string`, optional) — Required when `duration` is `until_date`. Ignored when `duration` is `cycles` or `until_revoked`.

### Request options

- `idempotencyKey` (`string`, optional) — Unique key used to safely retry this write for 24 hours without applying it twice.

### Returns

`PlanGrant`

## listPlanGrants

`$commet->customers->listPlanGrants(...)`

`GET /customers/{id}/plan-grants` · operation `list-plan-grants`

List the independent audit timeline for paid-plan access granted without checkout or payment credentials.

### Parameters

- `id` (`string`, required)

### Returns

`CustomersListPlanGrantsResult`

## createPlanGrant

`$commet->customers->createPlanGrant(...)`

`POST /customers/{id}/plan-grants` · operation `create-plan-grant`

Temporarily expand an active subscription's feature access using a higher plan in the same plan group. Billing, prices, periods, invoices, and the base subscription remain unchanged.

### Parameters

- `id` (`string`, required)
- `duration` (`string`, required)
- `subscriptionId` (`string`, required)
- `planId` (`string`, required) — The plan's ID (`pln_…`) or its code.
- `reason` (`string`, required)
- `durationCycles` (`int`, optional) — Required when `duration` is `cycles`. Ignored when `duration` is `until_date` or `until_revoked`.
- `expiresAt` (`string`, optional) — Required when `duration` is `until_date`. Ignored when `duration` is `cycles` or `until_revoked`.

### Request options

- `idempotencyKey` (`string`, optional) — Unique key used to safely retry this write for 24 hours without applying it twice.

### Returns

`PlanGrant`

## get

`$commet->customers->get(...)`

`GET /customers/{id}` · operation `get-customer`

Retrieve a customer by their public ID, including subscription status and metadata.

### Parameters

- `id` (`string`, required)

### Returns

`Customer`

## update

`$commet->customers->update(...)`

`PATCH /customers/{id}` · operation `update-customer`

Update a customer's name, external ID, or metadata.

### Parameters

- `id` (`string`, required)
- `email` (`string`, optional)
- `fullName` (`string`, optional)
- `taxDocument` (`string`, optional)
- `businessTaxId` (`string | null`, optional) — Business tax ID, such as an EU VAT number, a Peruvian RUC or an Argentine CUIT, for the country of the customer's address; its type comes from that country. Where Commet collects tax and that ID exempts business buyers, a valid ID replaces consumer tax with the business treatment; elsewhere it is stored as sent and does not change any charge. Send null to remove it.
- `externalId` (`string`, optional)
- `timezone` (`Timezone`, optional)
- `metadata` (`array`, optional)
- `address` (`UpdateCustomerParamsAddress`, optional)

### Request options

- `idempotencyKey` (`string`, optional) — Unique key used to safely retry this write for 24 hours without applying it twice.

### Returns

`Customer`

## createBatch

`$commet->customers->createBatch(...)`

`POST /customers/batch` · operation `batch-create-customers`

Create up to 100 customers in a single request. An entry with the externalId of a deleted customer creates a new customer. With planGroupId, each customer without an open subscription starts on that group's starting plan (see planGroupId).

### Parameters

- `customers` (`array`, required)
- `planGroupId` (`string`, optional) — Plan group whose starting plan the customer starts on when it has no open subscription: its signup trial, a trial without a payment method, when the group has one and the customer never had that plan, otherwise its default plan. A customer who already had the signup trial plan in a group without a default plan starts on none. Without it, no plan is assigned.

### Request options

- `idempotencyKey` (`string`, optional) — Unique key used to safely retry this write for 24 hours without applying it twice.

### Returns

`CustomerBatch`

## list

`$commet->customers->list(...)`

`GET /customers` · operation `list-customers`

List customers with cursor-based pagination.

### Parameters

- `cursor` (`string`, optional)
- `limit` (`int`, optional)
- `externalId` (`string`, optional)

### Returns

`CustomersListResult`

## create

`$commet->customers->create(...)`

`POST /customers` · operation `create-customer`

Create a new customer and answer 201 with it. Idempotent by externalId: when a customer with that externalId already exists, answer 200 with that customer unchanged instead of creating another. A deleted customer does not count: its externalId creates a new customer. With planGroupId, a customer without an open subscription starts on that group's starting plan (see planGroupId).

### Parameters

- `id` (`string`, optional)
- `externalId` (`string`, optional)
- `fullName` (`string`, optional)
- `taxDocument` (`string`, optional)
- `businessTaxId` (`string`, optional) — Business tax ID, such as an EU VAT number, a Peruvian RUC or an Argentine CUIT, for the country of the customer's address; its type comes from that country. Where Commet collects tax and that ID exempts business buyers, a valid ID replaces consumer tax with the business treatment; elsewhere it is stored as sent and does not change any charge.
- `address` (`CreateCustomerParamsAddress`, optional)
- `addressId` (`string`, optional)
- `email` (`string`, required)
- `timezone` (`Timezone`, optional)
- `metadata` (`array`, optional)
- `planGroupId` (`string`, optional) — Plan group whose starting plan the customer starts on when it has no open subscription: its signup trial, a trial without a payment method, when the group has one and the customer never had that plan, otherwise its default plan. A customer who already had the signup trial plan in a group without a default plan starts on none. Without it, no plan is assigned.

### Request options

- `idempotencyKey` (`string`, optional) — Unique key used to safely retry this write for 24 hours without applying it twice.

### Returns

`Customer`
