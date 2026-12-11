<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\CustomerAddress;
use Hsrcpay\RequestOptions;

/**
 * Addresses of one customer. No `account_id` anywhere: the customer id already identifies the account.
 *
 * @phpstan-import-type CreateCustomerAddressParams from \Hsrcpay\Params
 * @phpstan-import-type UpdateCustomerAddressParams from \Hsrcpay\Params
 */
final class CustomerAddresses extends AbstractResource
{
    /**
     * @param CreateCustomerAddressParams $params
     */
    public function create(string $customerId, array $params, ?RequestOptions $options = null): CustomerAddress
    {
        $path = '/v1/customers/'.$this->id($customerId, 'customerId').'/addresses';
        $body = $this->params($params, 'CreateCustomerAddress', 'customers.addresses.create params');

        return $this->object($this->request('POST', $path, [], $options, true, $body), CustomerAddress::class);
    }

    /**
     * @param UpdateCustomerAddressParams $params
     */
    public function update(string $customerId, string $addressId, array $params, ?RequestOptions $options = null): CustomerAddress
    {
        $body = $this->params($params, 'UpdateCustomerAddress', 'customers.addresses.update params');

        return $this->object($this->request('PATCH', $this->path($customerId, $addressId), [], $options, true, $body), CustomerAddress::class);
    }

    /** Sets the address as the default of its type. */
    public function markPrimary(string $customerId, string $addressId, ?RequestOptions $options = null): CustomerAddress
    {
        $path = $this->path($customerId, $addressId).'/mark-primary';

        return $this->object($this->request('POST', $path, [], $options, true, []), CustomerAddress::class);
    }

    public function delete(string $customerId, string $addressId, ?RequestOptions $options = null): void
    {
        $this->sendVoid($this->request('DELETE', $this->path($customerId, $addressId), [], $options));
    }

    private function path(string $customerId, string $addressId): string
    {
        return '/v1/customers/'.$this->id($customerId, 'customerId').'/addresses/'.$this->id($addressId, 'addressId');
    }
}
