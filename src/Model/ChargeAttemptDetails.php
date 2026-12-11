<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Provider records of one attempt.
 *
 * @property-read list<ChargeAuthorization> $authorizations Authorizations.
 * @property-read list<ChargeCapture> $captures Captures.
 * @property-read list<ThreeDsChallenge> $three_ds_challenges 3D Secure challenges.
 */
final class ChargeAttemptDetails extends HsrcpayObject
{
    protected const SCHEMA = [
        'authorizations' => 'list<ChargeAuthorization>',
        'captures' => 'list<ChargeCapture>',
        'three_ds_challenges' => 'list<ThreeDsChallenge>',
    ];

    protected const DEFAULTS = [
        'authorizations' => [],
        'captures' => [],
        'three_ds_challenges' => [],
    ];
}
