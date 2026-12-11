<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Http\HttpClient;
use Hsrcpay\Model\Account;
use Hsrcpay\RequestOptions;

/**
 * The account itself, its settings and its activity log.
 *
 * @phpstan-import-type UpdateAccountParams from \Hsrcpay\Params
 */
final class Accounts extends AbstractResource
{
    public readonly AccountSettings $settings;
    public readonly AccountActivity $activity;

    public function __construct(HttpClient $http)
    {
        parent::__construct($http);
        $this->settings = new AccountSettings($http);
        $this->activity = new AccountActivity($http);
    }

    public function retrieve(string $accountId, ?RequestOptions $options = null): Account
    {
        return $this->object($this->request('GET', '/v1/accounts/'.$this->id($accountId, 'accountId'), [], $options), Account::class);
    }

    /**
     * PUT, but every field is optional: omitted fields keep their value.
     *
     * @param UpdateAccountParams $params
     */
    public function update(string $accountId, array $params, ?RequestOptions $options = null): Account
    {
        $body = $this->params($params, 'UpdateAccount', 'account.update params');

        return $this->object($this->request('PUT', '/v1/accounts/'.$this->id($accountId, 'accountId'), [], $options, true, $body), Account::class);
    }
}
