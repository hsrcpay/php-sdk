<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Http\HttpClient;
use Hsrcpay\Model\Customer;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Customers, with their addresses, currency credits and entitlements as sub-resources.
 *
 * @phpstan-import-type CreateCustomerParams from \Hsrcpay\Params
 * @phpstan-import-type ListCustomersParams from \Hsrcpay\Params
 * @phpstan-import-type UpdateCustomerParams from \Hsrcpay\Params
 */
final class Customers extends AbstractResource
{
    public readonly CustomerAddresses $addresses;
    /** Currency credit balances: issue, apply and adjust. */
    public readonly CustomerCredits $credits;
    /** Resolved entitlements, grants and the per-feature credit ledger. */
    public readonly CustomerEntitlements $entitlements;

    public function __construct(HttpClient $http)
    {
        parent::__construct($http);
        $this->addresses = new CustomerAddresses($http);
        $this->credits = new CustomerCredits($http);
        $this->entitlements = new CustomerEntitlements($http);
    }

    /**
     * `account_id` is sent as a query parameter; omit it with an API key.
     *
     * @param CreateCustomerParams $params
     */
    public function create(array $params, ?RequestOptions $options = null): Customer
    {
        [$query, $body] = $this->split($this->params($params, 'CreateCustomer', 'customers.create params'));

        return $this->object($this->request('POST', '/v1/customers', $query, $options, true, $body), Customer::class);
    }

    /** The customer id identifies the account; there is no `account_id` parameter. */
    public function retrieve(string $customerId, ?RequestOptions $options = null): Customer
    {
        return $this->object($this->request('GET', '/v1/customers/'.$this->id($customerId, 'customerId'), [], $options), Customer::class);
    }

    /**
     * @param ListCustomersParams $params
     *
     * @return Page<Customer>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListCustomers', 'customers.list params'));

        return $this->paginate('/v1/customers', $query, Customer::class, $options);
    }

    /**
     * @param UpdateCustomerParams $params
     */
    public function update(string $customerId, array $params, ?RequestOptions $options = null): Customer
    {
        $path = '/v1/customers/'.$this->id($customerId, 'customerId');
        $body = $this->params($params, 'UpdateCustomer', 'customers.update params');

        return $this->object($this->request('PATCH', $path, [], $options, true, $body), Customer::class);
    }

    /**
     * Soft-deletes a customer. Answers 409 with `errorCode` `customer_has_active_subscriptions` while the customer
     * still has a subscription.
     */
    public function delete(string $customerId, ?RequestOptions $options = null): void
    {
        $this->sendVoid($this->request('DELETE', '/v1/customers/'.$this->id($customerId, 'customerId'), [], $options));
    }
}
