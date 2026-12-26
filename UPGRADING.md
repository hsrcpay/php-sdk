# Upgrading from 2.x to 3.0

| 2.x | 3.0 |
|---|---|
| `'amount' => '500'` on `checkoutSessions->updateAmount()`, customer credits (`max_amount` on `apply`), pending invoice items and invoice lines (also `unit_amount`) | `'amount' => 500`, an integer in minor units |
| `'fixed_amount' => 2900`, `customer_input_min`, `customer_input_max`, `customer_input_preset` on payment links | `'fixed_amount' => '2900'`, a string of digits |
| `'include_stats' => 'true'`, `'include_archived' => 'true'` | `'include_stats' => true`, `'include_archived' => true` |
| Any text for `guest` and `has_active_subscription` in `customers->list()` | `'true'` or `'false'` (`Hsrcpay\Enum\BooleanText`) |
| `Hsrcpay\Enum\RetrievePaymentProviderParamsSandboxMode` | `Hsrcpay\Enum\BooleanText` |
| `account->update()` returns `Account` | returns `AccountUpdateResult`, without the requirement fields |
| `address`, `city`, `state`, `zip` on `customers->update()` (the API ignored them) | `customers->addresses->create()` and `customers->addresses->update()` |
| Any value for `billing_cycle_anchor` on subscriptions, `period_start` and `period_end` on invoice lines | ISO 8601 text with `Z` or a UTC offset, or `null` |
| PHPStan type `CreatePaymentParamsPreferencesCard` in `payments->confirm()` preferences | `ConfirmPaymentParamsPreferencesCard`: `authentication` is required in it |
| A `false` query flag is left out | It is sent as `false`; leave the key out to send nothing |

`null` clears `name`, `phone` and `country` on `customers->update()`, and `customer_input_min` or `customer_input_max` on
`paymentLinks->update()`. `account->retrieve()` also returns `requirements_status`, `requirements` and `partner_suspension`. New methods:
`payments->lookupCard()` and `account->requirements->list()`, `retrieve()` and `submit()`.

# Upgrading from 1.x to 2.0

2.0 is generated from the HSRCPay OpenAPI document with sdkgen. It covers the current API, including customer wallets,
and changes the PHP surface.

| 1.x | 2.0 |
|---|---|
| `$payment->id` (model objects) | `$payment['id']` (arrays, typed for PHPStan in `Hsrcpay\Types`) |
| `new HsrcpayClient($key, new ClientOptions(maxRetries: 3))` | `new HsrcpayClient($key, ['max_retries' => 3])` |
| `HsrcpayClient::withAccessToken($token, new ClientOptions(...))` | `HsrcpayClient::withAccessToken($token, [...])` |
| `$oauth->exchangeCode(...)->access_token` | `$oauth->exchangeCode(...)['access_token']` |
| `Hsrcpay\Webhook\WebhookSignature::constructEvent()` | `Hsrcpay\Webhook::constructEvent()`, returns an array |
| `WebhookSignature::verify()` returns a bool | `Webhook::verifySignature()` throws `WebhookSignatureException` |
| `ErrorClassifier::classify($e)->kind` | `ErrorKind::of($e)`, `ErrorKind::isRetryable($e)` |
| `$page->autoPagingIterator()`, `hasNext()` | iterate `$page`, `hasNextPage()` |
| `subscriptions->update($id, ['days_until_due' => 7])` | `subscriptions->update($id, ['subscription' => ['days_until_due' => 7]])` |
| `subscriptions->cancel($id, [...])` | `subscriptions->cancel($id, ['cancel' => [...]])` |
| `invoices->update($id, [...])`, `invoices->lines->update(...)` | wrapped in `invoice` and `line` |
| `products->updateStatus($id, 'active')` (also prices) | `products->updateStatus($id, ['status' => 'active'])` |
| `paymentProviderConfigs->create($accountId, [...])` | `paymentProviderConfigs->create(['account_id' => $accountId, ...])` |
| `routingPolicy->save()` | `routingPolicy->draft->save()`, then `draft->publish()` |
| `ClientOptions(validateResponses: true)` | removed: replies are not checked at run time |
| No retry of `POST` calls without your own key | Calls the API deduplicates get a random `Idempotency-Key` and are retried |
