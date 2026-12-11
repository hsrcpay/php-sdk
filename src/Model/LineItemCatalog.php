<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Display snapshot of the catalog product and price a line item sells.
 *
 * @property-read CatalogProductSnapshot|null $product The product.
 * @property-read CatalogPriceSnapshot|null $price The price.
 */
final class LineItemCatalog extends HsrcpayObject
{
    protected const SCHEMA = [
        'product' => '?CatalogProductSnapshot',
        'price' => '?CatalogPriceSnapshot',
    ];
}
