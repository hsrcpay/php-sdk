<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Fields of a bank debit method.
 *
 * @property-read string $scheme Debit scheme. See `\Hsrcpay\Enum\BankDebitScheme`.
 * @property-read string|null $bank_name Name of the bank.
 * @property-read string|null $account_holder_masked Masked name of the account holder.
 * @property-read string|null $mandate_reference Mandate reference at the provider, when the scheme uses one.
 */
final class BankDebitDetails extends HsrcpayObject
{
    protected const SCHEMA = [
        'scheme' => 'string',
        'bank_name' => '?string',
        'account_holder_masked' => '?string',
        'mandate_reference' => '?string',
    ];

    protected const REQUIRED = ['scheme'];
}
