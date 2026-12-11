<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\BillingSettings as BillingSettingsModel;
use Hsrcpay\RequestOptions;

/**
 * Billing settings of an account: invoices, dunning, renewals, trials, proration and customer emails.
 *
 * @phpstan-import-type RetrieveBillingSettingsParams from \Hsrcpay\Params
 * @phpstan-import-type UpdateBillingSettingsParams from \Hsrcpay\Params
 */
final class BillingSettings extends AbstractResource
{
    /**
     * `account_id` is a query parameter; omit it with an API key.
     *
     * @param RetrieveBillingSettingsParams $params
     */
    public function retrieve(array $params = [], ?RequestOptions $options = null): BillingSettingsModel
    {
        $query = $this->toQuery($this->params($params, 'RetrieveBillingSettings', 'billingSettings.retrieve params'));

        return $this->object($this->request('GET', '/v1/billing/settings', $query, $options), BillingSettingsModel::class);
    }

    /**
     * Partial update; returns the full settings after the change. Omitted sections are kept, but the API resets the
     * fields left out of a sent section to their defaults, so send each changed section in full.
     *
     * @param UpdateBillingSettingsParams $params
     */
    public function update(array $params, ?RequestOptions $options = null): BillingSettingsModel
    {
        [$query, $body] = $this->split($this->params($params, 'UpdateBillingSettings', 'billingSettings.update params'));

        return $this->object($this->request('PATCH', '/v1/billing/settings', $query, $options, true, $body), BillingSettingsModel::class);
    }
}
