<?php

declare(strict_types=1);

namespace Hsrcpay;

use Hsrcpay\Resource\PublicCheckoutSessions;
use Hsrcpay\Resource\PublicPayments;

/**
 * Client for a publishable key (`pk_live_...` or `pk_test_...`). The API limits a publishable key to the hosted
 * checkout flow, so this client exposes exactly that: read a session by its token, set the customer-entered amount,
 * prepare the payment, then read or confirm it. Everything else needs a secret key and `HsrcpayClient`.
 */
final class HsrcpayPublicClient
{
    public readonly PublicCheckoutSessions $checkoutSessions;
    public readonly PublicPayments $payments;

    /**
     * @throws \InvalidArgumentException when the key is missing or is not a publishable key
     */
    public function __construct(string $publishableKey, ?ClientOptions $options = null)
    {
        $http = ClientFactory::http($publishableKey, KeyKind::Publishable, $options ?? new ClientOptions(), 'HsrcpayPublicClient');
        $this->checkoutSessions = new PublicCheckoutSessions($http);
        $this->payments = new PublicPayments($http);
    }
}
