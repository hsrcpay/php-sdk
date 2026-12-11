<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A saved payment method. Holds tokenized metadata only, never a card number or CVV.
 *
 * @property-read string $id Payment method id.
 * @property-read string $account_id Account the method belongs to.
 * @property-read string|null $customer_id Customer the method is attached to.
 * @property-read string $kind Kind of method. It decides the shape of `details`. See `\Hsrcpay\Enum\MethodKind`.
 * @property-read string $method_key Stable method key, for example `card:visa`, `wallet:cash_app_pay` or
 * `crypto:usdc@solana`.
 * @property-read string|null $display_brand Brand to show, for example `visa`, `cash_app_pay` or `usdc`.
 * @property-read string|null $display_suffix Suffix to show: the last 4 digits of a card, the end of a masked
 * handle or of an address.
 * @property-read string $status Whether the method can be used. See `\Hsrcpay\Enum\PaymentMethodStatus`.
 * @property-read bool $is_guest Whether this is a guest method that cannot be attached to a customer.
 * @property-read string|null $country Country code.
 * @property-read mixed $details Kind specific fields, never secrets. Read them typed with
 * `PaymentMethod::typed_details`.
 * @property-read PaymentMethodSavePreference|null $save_preference Result of the last attempt to save the method
 * for the customer.
 * @property-read string|null $fingerprint Fingerprint that identifies the same card or account across methods.
 * @property-read string|null $second_fingerprint Second fingerprint, computed another way.
 * @property-read array<string, mixed> $metadata Your key-value data.
 * @property-read bool $deleted Whether the method was deleted.
 * @property-read string $created_at When the method was created, ISO 8601.
 * @property-read string $updated_at When the method last changed, ISO 8601.
 */
final class PaymentMethod extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'customer_id' => '?string',
        'kind' => 'string',
        'method_key' => 'string',
        'display_brand' => '?string',
        'display_suffix' => '?string',
        'status' => 'string',
        'is_guest' => 'bool',
        'country' => '?string',
        'details' => 'mixed',
        'save_preference' => '?PaymentMethodSavePreference',
        'fingerprint' => '?string',
        'second_fingerprint' => '?string',
        'metadata' => 'map',
        'deleted' => 'bool',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'account_id', 'kind', 'method_key', 'status', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'is_guest' => false,
        'metadata' => [],
        'deleted' => false,
    ];
}
