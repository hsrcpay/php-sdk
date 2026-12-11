<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One execution step of a routing plan: a provider config and how it runs.
 *
 * @property-read string $configId Provider config of the step.
 * @property-read string $providerIdentifier Provider, for example `stripe`.
 * @property-read string|null $family Provider family.
 * @property-read string $methodKey Method key with the processing network, for example `card:visa`.
 * @property-read string|null $operation Provider operation. See `\Hsrcpay\Enum\ChargeOperation`.
 * @property-read string|null $captureMode How the charge is captured. See `\Hsrcpay\Enum\CaptureMode`.
 * @property-read string|null $customerAction What the customer has to do. See `\Hsrcpay\Enum\CustomerAction`.
 * @property-read string|null $cardFlow Cards: the flow of the step.
 * @property-read int|null $installments Installments of the step.
 * @property-read string|null $estimatedCostMinor Estimated cost in minor units, as a decimal string.
 * @property-read string|null $definitionHash Hash of the provider definition the step was planned with.
 * @property-read list<string> $preconditions The step runs only when one of these holds for the previous attempt
 * (3D Secure fallbacks). See `\Hsrcpay\Enum\StepPrecondition`.
 * @property-read mixed $crypto Crypto steps: finality and tolerances the charge is judged by.
 * @property-read int|null $timeout Provider call budget in milliseconds.
 */
final class ExecutionStep extends HsrcpayObject
{
    protected const SCHEMA = [
        'configId' => 'string',
        'providerIdentifier' => 'string',
        'family' => '?string',
        'methodKey' => 'string',
        'operation' => '?string',
        'captureMode' => '?string',
        'customerAction' => '?string',
        'cardFlow' => '?string',
        'installments' => '?int',
        'estimatedCostMinor' => '?string',
        'definitionHash' => '?string',
        'preconditions' => 'list<string>',
        'crypto' => 'mixed',
        'timeout' => '?int',
    ];

    protected const REQUIRED = ['configId', 'providerIdentifier', 'methodKey'];

    protected const DEFAULTS = [
        'preconditions' => [],
    ];
}
