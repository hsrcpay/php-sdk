<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Unit;

use Hsrcpay\Model;
use Hsrcpay\Tests\Support\Fixtures;
use Hsrcpay\Tests\Support\MockHttpClient;
use Hsrcpay\Tests\Support\TestClient;
use PHPUnit\Framework\TestCase;

final class PageTest extends TestCase
{
    public function testWalksEveryPageWithTheSameFilters(): void
    {
        $customer = Fixtures::get('customer');
        $second = ['id' => 'cus_2'] + $customer;
        $third = ['id' => 'cus_3'] + $customer;
        $http = new MockHttpClient(
            MockHttpClient::page([$customer], ['total' => 3, 'page' => 1, 'limit' => 1, 'pages' => 3]),
            MockHttpClient::page([$second], ['total' => 3, 'page' => 2, 'limit' => 1, 'pages' => 3]),
            MockHttpClient::page([$third], ['total' => 3, 'page' => 3, 'limit' => 1, 'pages' => 3]),
        );

        $page = TestClient::secret($http)->customers->list(['limit' => 1, 'external_reference' => 'x']);
        self::assertTrue($page->hasNext());
        self::assertSame(3, $page->total);
        self::assertCount(1, $page);

        $ids = [];
        foreach ($page->autoPagingIterator() as $item) {
            self::assertInstanceOf(Model\Customer::class, $item);
            $ids[] = $item->id;
        }

        self::assertSame([$customer['id'], 'cus_2', 'cus_3'], $ids);
        self::assertSame('https://api.test/v1/customers?limit=1&external_reference=x', (string) $http->requests[0]->getUri());
        self::assertSame('https://api.test/v1/customers?limit=1&external_reference=x&page=2', (string) $http->requests[1]->getUri());
        self::assertSame('https://api.test/v1/customers?limit=1&external_reference=x&page=3', (string) $http->requests[2]->getUri());
    }

    public function testLastPageHasNoNext(): void
    {
        $http = new MockHttpClient(MockHttpClient::page([Fixtures::get('customer')]));
        $page = TestClient::secret($http)->customers->list();

        self::assertFalse($page->hasNext());
        self::assertNull($page->nextPage());
        self::assertCount(1, iterator_to_array($page->autoPagingIterator(), false));
        self::assertCount(1, $http->requests);
    }
}
