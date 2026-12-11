<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\CheckoutSession;
use Hsrcpay\Model\PreparedCheckout;
use Hsrcpay\RequestOptions;

/**
 * Hosted-checkout steps open to a publishable key. Every call is identified by the session token.
 *
 * @phpstan-import-type UpdateCheckoutAmountParams from \Hsrcpay\Params
 * @phpstan-import-type PrepareCheckoutSessionParams from \Hsrcpay\Params
 */
final class PublicCheckoutSessions extends AbstractResource
{
    /**
     * The session plus the hosted-checkout fields `payment_method_types`, `payment_methods`, `payment` and the line
     * item `catalog`.
     */
    public function retrieveByToken(string $token, ?RequestOptions $options = null): CheckoutSession
    {
        return $this->object($this->request('GET', $this->path($token), [], $options), CheckoutSession::class);
    }

    /**
     * For sessions with `amount_mode` `CUSTOMER_INPUT`: call before `prepare`. Recomputes `final_amount`.
     *
     * @param UpdateCheckoutAmountParams $params
     */
    public function updateAmount(string $token, array $params, ?RequestOptions $options = null): CheckoutSession
    {
        $body = $this->params($params, 'UpdateCheckoutAmount', 'checkoutSessions.updateAmount params');

        return $this->object($this->request('PATCH', $this->path($token).'/amount', [], $options, true, $body), CheckoutSession::class);
    }

    /**
     * Stores the payer snapshot, moves the session to PROCESSING and creates (or reuses) the payment to confirm.
     *
     * @param PrepareCheckoutSessionParams $params
     */
    public function prepare(string $token, array $params = [], ?RequestOptions $options = null): PreparedCheckout
    {
        $body = $this->params($params, 'PrepareCheckoutSession', 'checkoutSessions.prepare params');

        return $this->object($this->request('POST', $this->path($token).'/prepare', [], $options, true, $body), PreparedCheckout::class);
    }

    private function path(string $token): string
    {
        return '/v1/checkout-sessions/token/'.$this->id($token, 'token');
    }
}
