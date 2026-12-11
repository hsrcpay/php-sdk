<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * What a confirm did. A declined card is a successful call with `ok` `false`.
 *
 * @property-read bool $ok `true` when the attempt succeeded, needs a customer step, is still processing or awaits
 * review; `false` when it was declined or failed.
 * @property-read list<mixed> $results Outcome of each provider attempt, as the provider adapter reported it.
 * @property-read mixed $latestResult Outcome of the last provider attempt, as the provider adapter reported it.
 * @property-read mixed $paymentNextAction What the customer does next, when the payment needs a customer step.
 * @property-read ChargeAttempt|null $latest_attempt Outcome of the last attempt of this confirm: decline class and
 * codes, and whether another confirm is worthwhile.
 */
final class ConfirmResult extends HsrcpayObject
{
    protected const SCHEMA = [
        'ok' => 'bool',
        'results' => 'list<mixed>',
        'latestResult' => 'mixed',
        'paymentNextAction' => 'mixed',
        'latest_attempt' => '?ChargeAttempt',
    ];

    protected const REQUIRED = ['ok'];

    protected const DEFAULTS = [
        'results' => [],
    ];
}
