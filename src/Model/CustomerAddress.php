<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A billing or shipping address of a customer.
 *
 * @property-read string $id Address id.
 * @property-read string $customer_id Customer the address belongs to.
 * @property-read string $type What the address is used for. See `\Hsrcpay\Enum\AddressType`.
 * @property-read bool $is_default Whether this is the default address of its type.
 * @property-read string|null $label Your label for the address.
 * @property-read string $country Country code.
 * @property-read string|null $city City.
 * @property-read string|null $state State or province.
 * @property-read string|null $line1 First address line.
 * @property-read string|null $line2 Second address line.
 * @property-read string|null $zip Postal code.
 * @property-read bool $deleted Whether the address was deleted.
 * @property-read string|null $deleted_at When the address was deleted, ISO 8601.
 * @property-read string $created_at When the address was created, ISO 8601.
 * @property-read string $updated_at When the address last changed, ISO 8601.
 */
final class CustomerAddress extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'customer_id' => 'string',
        'type' => 'string',
        'is_default' => 'bool',
        'label' => '?string',
        'country' => 'string',
        'city' => '?string',
        'state' => '?string',
        'line1' => '?string',
        'line2' => '?string',
        'zip' => '?string',
        'deleted' => 'bool',
        'deleted_at' => '?string',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'customer_id', 'type', 'country', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'is_default' => false,
        'deleted' => false,
    ];
}
