<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Fields of a bank transfer method.
 *
 * @property-read string $rail Transfer rail. See `\Hsrcpay\Enum\BankTransferRail`.
 * @property-read string|null $bank_name Name of the bank.
 * @property-read string|null $account_holder_masked Masked name of the account holder.
 */
final class BankTransferDetails extends HsrcpayObject
{
    protected const SCHEMA = [
        'rail' => 'string',
        'bank_name' => '?string',
        'account_holder_masked' => '?string',
    ];

    protected const REQUIRED = ['rail'];
}
