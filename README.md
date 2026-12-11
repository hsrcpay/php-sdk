# hsrcpay/hsrcpay-php

[![Packagist](https://img.shields.io/packagist/v/hsrcpay/hsrcpay-php?include_prereleases)](https://packagist.org/packages/hsrcpay/hsrcpay-php)
[![CI](https://github.com/hsrcpay/php-sdk/actions/workflows/ci.yaml/badge.svg)](https://github.com/hsrcpay/php-sdk/actions/workflows/ci.yaml)
[![License](https://img.shields.io/badge/license-HSRCPAY%20API%20Client-blue)](./LICENSE)

The official PHP SDK for [HSRCPay](https://hsrcpay.com): payments, customers, products and prices, hosted checkout,
payment links, subscriptions, invoices, entitlements and usage metering, webhooks and account settings, with typed
models, client-side validation and safe automatic retries.

## Install

```sh
composer require hsrcpay/hsrcpay-php
```

Requires PHP 8.1 or newer with `ext-json`. The only runtime dependencies are Guzzle 7 (the default HTTP client) and
the PSR HTTP interfaces.

## Quick start

```php
use Hsrcpay\HsrcpayClient;
use Hsrcpay\RequestOptions;

$hsrcpay = new HsrcpayClient(getenv('HSRCPAY_API_KEY'));

$payment = $hsrcpay->payments->create(['amount' => 2500, 'currency' => 'TRY']);

$confirmed = $hsrcpay->payments->confirm(
    $payment->id,
    ['payment_method' => ['type' => 'card', 'data' => ['name' => $name, 'pan' => $pan, 'month' => '12', 'year' => '2030', 'cvv' => $cvv]]],
    new RequestOptions(idempotencyKey: 'order-1042'),
);

$hsrcpay->payments->refund($confirmed->payment->id, ['reason' => 'CUSTOMER_REQUEST']);
```

Amounts are integers in minor units (`2500` is 25.00). Keys starting with `sk_test_` use the sandbox. More in
[examples/](examples).

`payment_method` is one of `['type' => 'card'|'wallet'|'crypto', 'data' => [...], 'save' => bool]`, a card the
provider's own page collects (`['type' => 'card', 'hosted' => true]`) or a saved method (`['id' => 'pm_...']`).

## Clients

| Client | Key | Where |
|---|---|---|
| `HsrcpayClient` | secret key, `sk_live_...` or `sk_test_...` | server side only |
| `HsrcpayPublicClient` | publishable key, `pk_live_...` or `pk_test_...` | hosted checkout calls: `checkoutSessions->retrieveByToken`, `updateAmount`, `prepare`; `payments->retrieve`, `confirm`, `methods`, `timeline` |

Each client refuses the other kind of key when it is built. Plugins connected through OAuth use
`HsrcpayClient::withAccessToken($accessToken)` instead of a key (see [Plugins: OAuth](#plugins-oauth)).

## Resources

| Resource | Methods |
|---|---|
| `payments` | `create`, `retrieve`, `list`, `confirm`, `capture`, `cancel`, `refund`, `accept`, `methods`, `timeline` |
| `charges`, `refunds` | `retrieve`, `list` |
| `transactions` | `retrieve` |
| `routingPlans` | `list`, `retrieve` |
| `routingPolicy` (+ `versions`) | `retrieve`, `save`, `disable`, `simulate`; `versions->list`, `versions->retrieve` |
| `disputes` | `list`, `retrieve`, `update`, `accept`, `createTest`, `closeTest` |
| `paymentMethods` | `list`, `retrieve`, `create`, `delete`, `attach`, `detach` |
| `paymentProviders` | `list`, `retrieve` |
| `paymentProviderConfigs` (+ `feeRules`) | `list`, `create`, `retrieve`, `update`, `delete`, `routing`; `feeRules->list`, `create`, `update`, `delete`, `options` |
| `customers` (+ `addresses`, `credits`, `entitlements`) | `create`, `retrieve`, `list`, `update`, `delete`; `addresses->create`, `update`, `markPrimary`, `delete`; `credits->balance`, `transactions`, `issue`, `apply`, `adjust`; `entitlements->active`, `grants->*`, `creditLedger->*` |
| `products` (+ `prices`, `features`) and `prices` | `create`, `retrieve`, `list`, `update`, `updateStatus`, `delete`, `usage`; `features->list`, `set`, `remove` |
| `checkoutSessions` | `create`, `retrieve`, `list`, `update`, `expire`, `search` |
| `paymentLinks` | `create`, `retrieve`, `list`, `update`, `archive`, `open`, `stats` |
| `subscriptions` (+ `changes`) | `create`, `retrieve`, `list`, `update`, `cancel`, `resume`; `changes->list`, `preview`, `schedule`, `cancel` |
| `invoices` (+ `lines`) | `create`, `retrieve`, `list`, `update`, `delete`, `finalize`, `markPaid`, `markUncollectible`, `void`; `lines->add`, `update`, `remove` |
| `billingSettings` | `retrieve`, `update` |
| `features` | `create`, `list`, `retrieve`, `update`, `archive` |
| `entitlements` | `check` |
| `meters`, `meterEvents` | `create`, `list`, `retrieve`, `update`, `deactivate`, `reactivate`, `eventSummaries`; `meterEvents->ingest` |
| `account` (+ `settings`, `activity`) | `retrieve`, `update`; `settings->retrieve`, `update`, `audit`; `activity->list`, `retrieve` |
| `webhooks` (+ `deliveries`) | `list`, `create`, `retrieve`, `update`, `delete`, `secret`; `deliveries->list`, `retrieve` |
| `reports` | `paymentsSummary`, `export` |
| `search` | `query` |

The request and response shapes match the [Node SDK](https://github.com/hsrcpay/node-sdk) and the
[API reference](https://hsrcpay.com/docs); the Node SDK's `docs/` folder describes each endpoint in detail.

## Configuration

```php
use Hsrcpay\ClientOptions;
use Hsrcpay\HsrcpayClient;

$hsrcpay = new HsrcpayClient($apiKey, new ClientOptions(
    timeout: 30.0,            // seconds per attempt
    maxRetries: 2,            // retries of a failed call that is safe to repeat
    retryDelay: 0.5,          // base backoff in seconds
    validateResponses: false, // true: check every reply against the models and throw on a mismatch
    httpClient: null,         // any PSR-18 client; Guzzle by default
));
```

`baseUrl` (default `https://api.hsrcpay.com`) keeps its path, so a proxy such as `https://proxy.example/hsrcpay` works.
`requestFactory` and `streamFactory` take PSR-17 factories when you pass your own PSR-18 client; Guzzle's are used
otherwise. Per call, `RequestOptions` sets `idempotencyKey`, `timeout` and `maxRetries`. With your own PSR-18 client,
the timeout is that client's own setting: PSR-18 has no per-request timeout.

## Responses

Every reply becomes a typed, read-only model in `Hsrcpay\Model` with `@property-read` docs for IDEs and static
analysis: `$payment->status`, `$payment['status']` and `$payment->toArray()` (the raw API data) all work. Fields the API
may leave out get their documented default. Enum-like fields are strings, with the known values as constants in
`Hsrcpay\Enum` (for example `PaymentStatus::SUCCEEDED`); a value added by the API later does not break parsing.
Integers the API sends as strings (credit balances, fee amounts) are read as `int`, and kept as the exact digit string
when they do not fit a PHP integer.

Lists return `Hsrcpay\Page`: `data`, `total`, `page`, `limit`, `pages`, `hasNext()`, `nextPage()` and
`autoPagingIterator()`, which walks every page with the same filters:

```php
foreach ($hsrcpay->customers->list(['limit' => 100])->autoPagingIterator() as $customer) {
    // ...
}
```

## Errors

| Exception | When |
|---|---|
| `Hsrcpay\Exception\ValidationException` | Bad arguments, refused before any request: unknown or missing keys, bad `page`/`limit`, more than 100 metadata keys, empty ids, a malformed `payment_method`. `issues` lists them. |
| `Hsrcpay\Exception\ApiException` | The API answered with an error. `status`, `errorCode`, `details`, `body`, `requestId` and `retryAfter` describe it. |
| `Hsrcpay\Exception\ConnectionException` | No usable reply: network failure or a success body that is not JSON. |
| `Hsrcpay\Exception\TimeoutException` | Extends `ConnectionException`: the attempt took longer than `timeout`. |
| `Hsrcpay\Exception\ResponseValidationException` | With `validateResponses`, the reply does not match the model. |
| `Hsrcpay\Exception\WebhookSignatureException` | The webhook signature does not match the payload. |

All of them extend `Hsrcpay\Exception\HsrcpayException`. `ErrorClassifier::classify($e)` maps any of them to an
`ErrorKind` (`Authentication`, `NotFound`, `RateLimited`, `Server`, `Network`, `Timeout`, ...) and tells whether trying
again later can help.

## Retries and idempotency

- `GET`, `PUT` and `DELETE` are retried on 429, 502, 503, 504 and network failures, up to `maxRetries` times.
- `POST` and `PATCH` are retried only where the API honors `Idempotency-Key` and you set one: today that is
  `payments->confirm`. Other writes are sent once.
- `routingPolicy->save` is not retried unless you ask for it with `RequestOptions(maxRetries: ...)`.
- Backoff is `retryDelay * 2^attempt` plus jitter, at most 8 seconds. A `Retry-After` of 8 seconds or less is honored;
  a longer one is not slept through: the call fails at once with `ApiException::$retryAfter` set.

## Webhooks

Every delivery carries `X-Hsrcpay-Signature: sha256=<hex>`, the HMAC-SHA256 of the raw body keyed with the endpoint's
secret (`$hsrcpay->webhooks->secret($id)->secret`).

```php
use Hsrcpay\Webhook\WebhookSignature;

$event = WebhookSignature::constructEvent(
    file_get_contents('php://input'),
    $_SERVER['HTTP_X_HSRCPAY_SIGNATURE'] ?? null,
    getenv('HSRCPAY_WEBHOOK_SECRET'),
);
```

`WebhookSignature::verify()` returns `true` or `false` only. Comparison is constant time. Deliveries are retried and
carry no timestamp, so dedupe on `$event->id`. A full endpoint is in
[examples/webhook-endpoint.php](examples/webhook-endpoint.php).

## E-commerce plugins and hosting platforms

The SDK is built to run inside WooCommerce, WHMCS, OpenCart, PrestaShop and Magento modules:

- PHP 8.1 or newer, no extensions beyond `ext-json` (`ext-curl` is used by Guzzle when present, with a stream
  fallback), no global state, no output, no error handler changes.
- Wide dependency ranges: Guzzle `^7.4.5`, `guzzlehttp/psr7` `^2.4.5`, `psr/http-message` `^1.1 || ^2.0`. CI tests the
  oldest allowed versions too, so the SDK installs next to the Guzzle a platform already ships.
- Bring your own HTTP stack: pass the platform's PSR-18 client (for example Magento's or Symfony's) as `httpClient`.
- Plugins distributed as a ZIP (WordPress.org, PrestaShop Addons) should prefix vendor namespaces with a tool such as
  PHP-Scoper or Strauss to avoid clashes with other plugins that ship another Guzzle.

## Plugins: OAuth

A plugin connects to merchant accounts with OAuth 2.0 authorization code + PKCE (S256) under its fixed public client
id, never with a pasted secret key:

```php
use Hsrcpay\HsrcpayClient;
use Hsrcpay\OAuth\OAuth;
use Hsrcpay\OAuth\Pkce;

$oauth = new OAuth('hsrcpay_wordpress');
$pkce = Pkce::generate();               // store $pkce->verifier and $state server-side
header('Location: '.$oauth->authorizeUrl($redirectUri, $pkce->challenge, $state));

// On the redirect, after checking state:
$token = $oauth->exchangeCode($_GET['code'], $verifier, $redirectUri);
$accountId = $token->accounts[0]->account_id;

$client = HsrcpayClient::withAccessToken($token->access_token);
$client->payments->list(['account_id' => $accountId]);
```

- Access tokens live `expires_in` seconds (15 minutes). `$oauth->refresh($refreshToken)` returns new tokens and
  invalidates the old refresh token: store the new one first, and never refresh the same token from two processes at
  once, because a reused refresh token revokes the installation. Token calls are never retried.
- `$oauth->revoke($refreshToken)` disconnects the site. `Pkce`, `InstallationToken` and `OAuth` hide secrets from
  `var_dump`.
- With an access token, pass `account_id` wherever a call takes it; calls on an object id (`capture`, `cancel`, ...)
  find the account from the object.

## Development

```sh
composer install
composer check      # php-cs-fixer (dry run), PHPStan at max level, unit and e2e tests
composer test:unit
composer test:e2e   # runs the SDK over a real socket against a scripted local server (php -S)
```

The tests never call the real API. See [CONTRIBUTING.md](CONTRIBUTING.md).

## Support

Bugs and feature requests: [GitHub issues](https://github.com/hsrcpay/php-sdk/issues). Security issues: see
[SECURITY.md](SECURITY.md).

## License

[HSRCPAY API Client License v1.0](./LICENSE).
