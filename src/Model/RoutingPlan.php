<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The provider routing decision of one confirm.
 *
 * @property-read string $id Routing plan id.
 * @property-read string $account_id Owning account.
 * @property-read string $payment_id The payment the plan was built for.
 * @property-read string|null $request_id Request id of the confirm.
 * @property-read string|null $trace_id Trace id of the confirm.
 * @property-read int $current_index Index of the current step in `candidates`.
 * @property-read string $routing_origin What decided the order. See `\Hsrcpay\Enum\RoutingOrigin`.
 * @property-read mixed $candidates Execution steps in run order, as stored. Read them typed with
 * `RoutingPlan::steps`.
 * @property-read mixed $metadata Plan metadata; `rejected` lists the configs left out of the plan, with the reason.
 * @property-read string $created_at When the plan was created, ISO 8601.
 * @property-read string $updated_at When the plan last changed, ISO 8601.
 * @property-read list<Charge>|null $charges Charges of the plan; present with `include_charges`.
 * @property-read RoutingPlanPayment|null $payment The payment of the plan; present with `include_payment`.
 */
final class RoutingPlan extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'payment_id' => 'string',
        'request_id' => '?string',
        'trace_id' => '?string',
        'current_index' => 'int',
        'routing_origin' => 'string',
        'candidates' => 'mixed',
        'metadata' => 'mixed',
        'created_at' => 'string',
        'updated_at' => 'string',
        'charges' => '?list<Charge>',
        'payment' => '?RoutingPlanPayment',
    ];

    protected const REQUIRED = ['id', 'account_id', 'payment_id', 'current_index', 'routing_origin', 'created_at', 'updated_at'];
}
