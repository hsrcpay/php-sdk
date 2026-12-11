<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\Transaction;
use Hsrcpay\RequestOptions;

/**
 * The payment context of one payment.
 */
final class Transactions extends AbstractResource
{
    /** Looks up by payment id, not by transaction id: a transaction is the payment context of one payment. */
    public function retrieve(string $paymentId, ?RequestOptions $options = null): Transaction
    {
        return $this->object($this->request('GET', '/v1/transactions/'.$this->id($paymentId, 'paymentId'), [], $options), Transaction::class);
    }
}
