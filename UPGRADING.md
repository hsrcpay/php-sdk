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
