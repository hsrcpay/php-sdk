<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * 3D Secure fields, as reported by the provider.
 *
 * @property-read string|null $eci Electronic commerce indicator.
 * @property-read string|null $cavv Cardholder authentication verification value.
 * @property-read string|null $xid 3D Secure 1 transaction id.
 * @property-read string|null $md_status MD status.
 * @property-read string|null $transaction_id Transaction id (the `xid`).
 * @property-read string|null $ds_trans_id Directory server transaction id.
 * @property-read string|null $acs_trans_id ACS transaction id.
 * @property-read string|null $three_ds_version 3D Secure version.
 * @property-read string|null $trans_status Transaction status.
 * @property-read string|null $authentication_value Authentication value.
 * @property-read bool|null $liability_shift Whether the liability shifted to the issuer.
 * @property-read string|null $enrolled Enrollment status.
 */
final class ThreeDsData extends HsrcpayObject
{
    protected const SCHEMA = [
        'eci' => '?string',
        'cavv' => '?string',
        'xid' => '?string',
        'md_status' => '?string',
        'transaction_id' => '?string',
        'ds_trans_id' => '?string',
        'acs_trans_id' => '?string',
        'three_ds_version' => '?string',
        'trans_status' => '?string',
        'authentication_value' => '?string',
        'liability_shift' => '?bool',
        'enrolled' => '?string',
    ];
}
