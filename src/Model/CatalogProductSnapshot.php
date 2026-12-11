<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The product of a line item, as shown on hosted checkout.
 *
 * @property-read string $id Product id.
 * @property-read string $name Name.
 * @property-read string|null $description Description.
 * @property-read list<string> $images Image URLs.
 * @property-read list<string> $marketing_features Bullet points.
 * @property-read string|null $unit_label Unit name.
 * @property-read string|null $url Public product page.
 */
final class CatalogProductSnapshot extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'name' => 'string',
        'description' => '?string',
        'images' => 'list<string>',
        'marketing_features' => 'list<string>',
        'unit_label' => '?string',
        'url' => '?string',
    ];

    protected const REQUIRED = ['id', 'name'];

    protected const DEFAULTS = [
        'images' => [],
        'marketing_features' => [],
    ];
}
