<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\PaymentProvider;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * The read-only provider catalog. Each entry lists the credentials and options a connection needs and the methods
 * the provider supports. Connect a provider with `paymentProviderConfigs->create()`.
 *
 * @phpstan-import-type ListPaymentProvidersParams from \Hsrcpay\Params
 * @phpstan-import-type RetrievePaymentProviderParams from \Hsrcpay\Params
 */
final class PaymentProviders extends AbstractResource
{
    /**
     * One page of the catalog, ordered by name.
     *
     * @param ListPaymentProvidersParams $params
     *
     * @return Page<PaymentProvider>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = self::catalogQuery($this->toQuery($this->params($params, 'ListPaymentProviders', 'paymentProviders.list params')));

        return $this->paginate('/v1/payment-providers', $query, PaymentProvider::class, $options);
    }

    /**
     * One provider by its identifier, for example `stripe`.
     *
     * @param RetrievePaymentProviderParams $params
     */
    public function retrieve(string $identifier, array $params = [], ?RequestOptions $options = null): PaymentProvider
    {
        $path = '/v1/payment-providers/'.$this->id($identifier, 'identifier');
        $query = self::catalogQuery($this->toQuery($this->params($params, 'RetrievePaymentProvider', 'paymentProviders.retrieve params')));

        return $this->object($this->request('GET', $path, $query, $options), PaymentProvider::class);
    }

    /**
     * `sandbox_mode=false` means production only, so it is sent as a string: the HTTP layer drops a boolean `false`.
     *
     * @param array<string, scalar|null> $query
     *
     * @return array<string, scalar|null>
     */
    private static function catalogQuery(array $query): array
    {
        if (\is_bool($query['sandbox_mode'] ?? null)) {
            $query['sandbox_mode'] = $query['sandbox_mode'] ? 'true' : 'false';
        }

        return $query;
    }
}
