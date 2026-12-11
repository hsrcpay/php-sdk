<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * What references a product.
 *
 * @property-read string $product_id The product.
 * @property-read int $prices Number of prices.
 * @property-read int $payments Number of payments.
 * @property-read int $charges Number of charges.
 * @property-read int $checkout_session_line_items Number of checkout session line items.
 * @property-read int $payment_link_line_items Number of payment link line items.
 * @property-read int $invoice_line_items Number of invoice line items.
 * @property-read bool $deletable False once anything references the product; archive it instead.
 */
final class ProductUsage extends HsrcpayObject
{
    protected const SCHEMA = [
        'product_id' => 'string',
        'prices' => 'int',
        'payments' => 'int',
        'charges' => 'int',
        'checkout_session_line_items' => 'int',
        'payment_link_line_items' => 'int',
        'invoice_line_items' => 'int',
        'deletable' => 'bool',
    ];

    protected const REQUIRED = ['product_id', 'prices', 'payments', 'charges', 'checkout_session_line_items', 'payment_link_line_items', 'invoice_line_items', 'deletable'];
}
