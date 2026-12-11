<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Fields of a card method.
 *
 * @property-read string|null $brand Printed brand. null while a provider-hosted card page has not reported it. See
 * `\Hsrcpay\Enum\CardNetwork`.
 * @property-read list<string> $acceptance_networks Every network that can process the card, printed brand first.
 * See `\Hsrcpay\Enum\CardNetwork`.
 * @property-read string|null $funding How the card is funded. See `\Hsrcpay\Enum\CardFunding`.
 * @property-read string|null $issuer Issuing bank.
 * @property-read int|null $iin First digits of the card number (issuer identification number).
 * @property-read int|null $exp_month Expiry month, 1 to 12.
 * @property-read int|null $exp_year Expiry year.
 * @property-read string|null $holder_name_masked Masked name of the card holder.
 */
final class CardDetails extends HsrcpayObject
{
    protected const SCHEMA = [
        'brand' => '?string',
        'acceptance_networks' => 'list<string>',
        'funding' => '?string',
        'issuer' => '?string',
        'iin' => '?int',
        'exp_month' => '?int',
        'exp_year' => '?int',
        'holder_name_masked' => '?string',
    ];

    protected const DEFAULTS = [
        'acceptance_networks' => [],
    ];
}
