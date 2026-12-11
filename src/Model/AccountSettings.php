<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Every setting of an account for one mode.
 *
 * @property-read string $mode The mode the values belong to: the mode of the key. See `\Hsrcpay\Enum\SettingsMode`.
 * @property-read list<AccountSetting> $settings The settings.
 */
final class AccountSettings extends HsrcpayObject
{
    protected const SCHEMA = [
        'mode' => 'string',
        'settings' => 'list<AccountSetting>',
    ];

    protected const REQUIRED = ['mode'];

    protected const DEFAULTS = [
        'settings' => [],
    ];
}
