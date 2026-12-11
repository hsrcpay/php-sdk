<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\AccountActivityEvent;
use Hsrcpay\Model\AccountActivityPage;
use Hsrcpay\RequestOptions;

/**
 * Activity log of an account, newest first, with cursor pagination.
 *
 * @phpstan-import-type ListAccountActivityParams from \Hsrcpay\Params
 */
final class AccountActivity extends AbstractResource
{
    /**
     * Pass `next_cursor` as `starting_after` to read the next page. `actor_type` takes a list and is sent
     * comma-separated.
     *
     * @param ListAccountActivityParams $params
     */
    public function list(string $accountId, array $params = [], ?RequestOptions $options = null): AccountActivityPage
    {
        $query = $this->toQuery($this->params($params, 'ListAccountActivity', 'account.activity.list params'));
        if ('' === ($query['actor_type'] ?? null)) {
            unset($query['actor_type']);
        }

        return $this->object($this->request('GET', $this->path($accountId), $query, $options), AccountActivityPage::class);
    }

    public function retrieve(string $accountId, string $eventId, ?RequestOptions $options = null): AccountActivityEvent
    {
        $path = $this->path($accountId).'/'.$this->id($eventId, 'eventId');

        return $this->object($this->request('GET', $path, [], $options), AccountActivityEvent::class);
    }

    private function path(string $accountId): string
    {
        return '/v1/accounts/'.$this->id($accountId, 'accountId').'/activity';
    }
}
