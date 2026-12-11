<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A person or company that payments, subscriptions and invoices belong to.
 *
 * @property-read string $id Customer id.
 * @property-read string $account_id Account the customer belongs to.
 * @property-read string|null $name Name.
 * @property-read string|null $email Email address.
 * @property-read string|null $phone Phone number.
 * @property-read string|null $country Country code.
 * @property-read string|null $external_reference Your own id for this customer, unique per account among live
 * customers.
 * @property-read list<string> $alternate_emails Further email addresses.
 * @property-read bool $is_guest Whether this is a guest checkout identity rather than a saved customer.
 * @property-read array<string, mixed> $metadata Your key-value data.
 * @property-read bool $deleted Whether the customer was deleted.
 * @property-read list<CustomerAddress> $addresses Billing and shipping addresses.
 * @property-read string $created_at When the customer was created, ISO 8601.
 * @property-read string $updated_at When the customer last changed, ISO 8601.
 */
final class Customer extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'name' => '?string',
        'email' => '?string',
        'phone' => '?string',
        'country' => '?string',
        'external_reference' => '?string',
        'alternate_emails' => 'list<string>',
        'is_guest' => 'bool',
        'metadata' => 'map',
        'deleted' => 'bool',
        'addresses' => 'list<CustomerAddress>',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'account_id', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'alternate_emails' => [],
        'is_guest' => false,
        'metadata' => [],
        'deleted' => false,
        'addresses' => [],
    ];
}
