<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Response fields of the card network, as reported by the provider.
 *
 * @property-read string|null $provider_reference The provider's reference.
 * @property-read string|null $auth_code Authorization code.
 * @property-read string|null $rrn Retrieval reference number.
 * @property-read string|null $stan System trace audit number.
 * @property-read string|null $host_response_code Host response code.
 * @property-read string|null $response_code Response code.
 * @property-read string|null $response_message Response message.
 */
final class NetworkResponse extends HsrcpayObject
{
    protected const SCHEMA = [
        'provider_reference' => '?string',
        'auth_code' => '?string',
        'rrn' => '?string',
        'stan' => '?string',
        'host_response_code' => '?string',
        'response_code' => '?string',
        'response_message' => '?string',
    ];
}
