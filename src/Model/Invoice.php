<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A bill for a customer.
 *
 * @property-read string $id Invoice id.
 * @property-read string $account_id Account the invoice belongs to.
 * @property-read string $customer_id The billed customer.
 * @property-read string|null $subscription_id The subscription the invoice bills.
 * @property-read string $status Status of the invoice. See `\Hsrcpay\Enum\InvoiceStatus`.
 * @property-read string $reason Why the invoice was created. See `\Hsrcpay\Enum\InvoiceReason`.
 * @property-read string $currency Currency of every amount. See `\Hsrcpay\Enum\Currency`.
 * @property-read int $subtotal Sum of the lines before tax, discounts and credit, in minor units.
 * @property-read int $tax_amount Tax in minor units.
 * @property-read int $discount_amount Discounts in minor units.
 * @property-read int $credit_amount Customer credit applied, in minor units.
 * @property-read int $total Total in minor units.
 * @property-read int $amount_due Amount to collect, in minor units.
 * @property-read int $amount_paid Amount paid, in minor units.
 * @property-read int $amount_remaining Amount still to pay, in minor units.
 * @property-read string|null $due_at When the invoice is due, ISO 8601.
 * @property-read string|null $finalized_at When the invoice was finalized, ISO 8601.
 * @property-read string|null $paid_at When the invoice was paid, ISO 8601.
 * @property-read string|null $voided_at When the invoice was voided, ISO 8601.
 * @property-read string|null $expired_at When the invoice expired, ISO 8601.
 * @property-read string|null $public_token Token of the hosted invoice page.
 * @property-read string|null $hosted_url URL of the hosted invoice page.
 * @property-read string|null $pdf_url URL of the invoice PDF.
 * @property-read string|null $number Sequential invoice number, set at finalization.
 * @property-read string|null $description Description shown on the invoice.
 * @property-read string|null $collection_behavior Per-invoice collection behavior; null falls back to the
 * subscription, then the account settings. See `\Hsrcpay\Enum\CollectionBehavior`.
 * @property-read string|null $overdue_at When the invoice became overdue, ISO 8601.
 * @property-read string|null $idempotency_key Idempotency key the invoice was created with.
 * @property-read mixed $customer_snapshot Billed-to details of the customer, frozen at finalization (`id`, `name`,
 * `email`, `phone`, `country`, `external_reference`, `addresses`). null on a draft.
 * @property-read array<string, mixed> $metadata Metadata of the invoice.
 * @property-read string $created_at When the invoice was created, ISO 8601.
 * @property-read string $updated_at When the invoice last changed, ISO 8601.
 * @property-read list<InvoiceLineItem> $lines Line items of the invoice.
 */
final class Invoice extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'customer_id' => 'string',
        'subscription_id' => '?string',
        'status' => 'string',
        'reason' => 'string',
        'currency' => 'string',
        'subtotal' => 'int',
        'tax_amount' => 'int',
        'discount_amount' => 'int',
        'credit_amount' => 'int',
        'total' => 'int',
        'amount_due' => 'int',
        'amount_paid' => 'int',
        'amount_remaining' => 'int',
        'due_at' => '?string',
        'finalized_at' => '?string',
        'paid_at' => '?string',
        'voided_at' => '?string',
        'expired_at' => '?string',
        'public_token' => '?string',
        'hosted_url' => '?string',
        'pdf_url' => '?string',
        'number' => '?string',
        'description' => '?string',
        'collection_behavior' => '?string',
        'overdue_at' => '?string',
        'idempotency_key' => '?string',
        'customer_snapshot' => 'mixed',
        'metadata' => 'map',
        'created_at' => 'string',
        'updated_at' => 'string',
        'lines' => 'list<InvoiceLineItem>',
    ];

    protected const REQUIRED = ['id', 'account_id', 'customer_id', 'status', 'reason', 'currency', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'subtotal' => 0,
        'tax_amount' => 0,
        'discount_amount' => 0,
        'credit_amount' => 0,
        'total' => 0,
        'amount_due' => 0,
        'amount_paid' => 0,
        'amount_remaining' => 0,
        'metadata' => [],
        'lines' => [],
    ];
}
