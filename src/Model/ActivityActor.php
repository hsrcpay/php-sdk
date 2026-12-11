<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Who did an action.
 *
 * @property-read string $type Type of the actor. See `\Hsrcpay\Enum\ActivityActorType`.
 * @property-read string|null $id Set only for the account's own keys; other actor ids stay hidden.
 * @property-read string|null $label Masked label of the actor. Platform actions show as the platform.
 */
final class ActivityActor extends HsrcpayObject
{
    protected const SCHEMA = [
        'type' => 'string',
        'id' => '?string',
        'label' => '?string',
    ];

    protected const REQUIRED = ['type'];
}
