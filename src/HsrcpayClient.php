<?php

declare(strict_types=1);

namespace Hsrcpay;

use Hsrcpay\Resource\Accounts;
use Hsrcpay\Resource\BillingSettings;
use Hsrcpay\Resource\Charges;
use Hsrcpay\Resource\CheckoutSessions;
use Hsrcpay\Resource\Customers;
use Hsrcpay\Resource\Disputes;
use Hsrcpay\Resource\Entitlements;
use Hsrcpay\Resource\Features;
use Hsrcpay\Resource\Invoices;
use Hsrcpay\Resource\MeterEvents;
use Hsrcpay\Resource\Meters;
use Hsrcpay\Resource\PaymentLinks;
use Hsrcpay\Resource\PaymentMethods;
use Hsrcpay\Resource\PaymentProviderConfigs;
use Hsrcpay\Resource\PaymentProviders;
use Hsrcpay\Resource\Payments;
use Hsrcpay\Resource\Prices;
use Hsrcpay\Resource\Products;
use Hsrcpay\Resource\Refunds;
use Hsrcpay\Resource\Reports;
use Hsrcpay\Resource\RoutingPlans;
use Hsrcpay\Resource\RoutingPolicy;
use Hsrcpay\Resource\Search;
use Hsrcpay\Resource\Subscriptions;
use Hsrcpay\Resource\Transactions;
use Hsrcpay\Resource\Webhooks;

/**
 * Server-side client for a secret key (`sk_live_...` or `sk_test_...`): the full account API. Test keys use the
 * sandbox. For a publishable key use `HsrcpayPublicClient`. Plugins connected through OAuth use `withAccessToken`
 * (see `OAuth\OAuth`).
 *
 * ```php
 * $hsrcpay = new HsrcpayClient(getenv('HSRCPAY_SECRET_KEY'));
 * $payment = $hsrcpay->payments->create(['amount' => 1999, 'currency' => 'USD']);
 * ```
 */
final class HsrcpayClient
{
    // Payments
    public readonly Payments $payments;
    public readonly Charges $charges;
    public readonly Refunds $refunds;
    public readonly Disputes $disputes;
    public readonly Transactions $transactions;
    public readonly RoutingPlans $routingPlans;
    public readonly RoutingPolicy $routingPolicy;
    public readonly PaymentMethods $paymentMethods;
    public readonly PaymentProviders $paymentProviders;
    public readonly PaymentProviderConfigs $paymentProviderConfigs;
    // Customers and catalog
    public readonly Customers $customers;
    public readonly Products $products;
    public readonly Prices $prices;
    public readonly CheckoutSessions $checkoutSessions;
    public readonly PaymentLinks $paymentLinks;
    // Billing
    public readonly Subscriptions $subscriptions;
    public readonly Invoices $invoices;
    public readonly BillingSettings $billingSettings;
    public readonly Features $features;
    public readonly Entitlements $entitlements;
    public readonly Meters $meters;
    public readonly MeterEvents $meterEvents;
    // Account
    public readonly Accounts $account;
    public readonly Webhooks $webhooks;
    public readonly Reports $reports;
    public readonly Search $search;

    /**
     * @throws \InvalidArgumentException when the key is missing or is not a secret key
     */
    public function __construct(string $apiKey, ?ClientOptions $options = null)
    {
        $this->wire(ClientFactory::http($apiKey, KeyKind::Secret, $options ?? new ClientOptions(), 'HsrcpayClient'));
    }

    /**
     * A client that authenticates with an installation access token, the `access_token` of `OAuth\OAuth::exchangeCode`
     * or `refresh`. Name the account with `account_id` in the params, as with a secret key. Access tokens live 15
     * minutes: refresh them with `OAuth\OAuth::refresh` and build a new client.
     *
     * ```php
     * $client = HsrcpayClient::withAccessToken($token->access_token);
     * $client->payments->list(['account_id' => $token->accounts[0]->account_id]);
     * ```
     *
     * @throws \InvalidArgumentException when the token is missing or is an API key
     */
    public static function withAccessToken(string $accessToken, ?ClientOptions $options = null): self
    {
        $client = (new \ReflectionClass(self::class))->newInstanceWithoutConstructor();
        $client->wire(ClientFactory::accessTokenHttp($accessToken, $options ?? new ClientOptions()));

        return $client;
    }

    private function wire(Http\HttpClient $http): void
    {
        $this->payments = new Payments($http);
        $this->charges = new Charges($http);
        $this->refunds = new Refunds($http);
        $this->disputes = new Disputes($http);
        $this->transactions = new Transactions($http);
        $this->routingPlans = new RoutingPlans($http);
        $this->routingPolicy = new RoutingPolicy($http);
        $this->paymentMethods = new PaymentMethods($http);
        $this->paymentProviders = new PaymentProviders($http);
        $this->paymentProviderConfigs = new PaymentProviderConfigs($http);
        $this->customers = new Customers($http);
        $this->products = new Products($http);
        $this->prices = new Prices($http);
        $this->checkoutSessions = new CheckoutSessions($http);
        $this->paymentLinks = new PaymentLinks($http);
        $this->subscriptions = new Subscriptions($http);
        $this->invoices = new Invoices($http);
        $this->billingSettings = new BillingSettings($http);
        $this->features = new Features($http);
        $this->entitlements = new Entitlements($http);
        $this->meters = new Meters($http);
        $this->meterEvents = new MeterEvents($http);
        $this->account = new Accounts($http);
        $this->webhooks = new Webhooks($http);
        $this->reports = new Reports($http);
        $this->search = new Search($http);
    }
}
