<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Your answer to a dispute. Every field is optional until submission.
 *
 * @property-read string|null $product_description What was sold.
 * @property-read string|null $customer_name Name of the customer.
 * @property-read string|null $customer_email Email address of the customer.
 * @property-read string|null $customer_communication Communication with the customer.
 * @property-read string|null $shipping_carrier Shipping carrier.
 * @property-read string|null $shipping_tracking_number Shipping tracking number.
 * @property-read string|null $shipping_date Shipping date.
 * @property-read string|null $refund_policy Your refund policy.
 * @property-read string|null $cancellation_policy Your cancellation policy.
 * @property-read string|null $uncategorized_text Any other evidence.
 */
final class DisputeEvidence extends HsrcpayObject
{
    protected const SCHEMA = [
        'product_description' => '?string',
        'customer_name' => '?string',
        'customer_email' => '?string',
        'customer_communication' => '?string',
        'shipping_carrier' => '?string',
        'shipping_tracking_number' => '?string',
        'shipping_date' => '?string',
        'refund_policy' => '?string',
        'cancellation_policy' => '?string',
        'uncategorized_text' => '?string',
    ];
}
