<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\CreditAdjustment;
use Hsrcpay\Model\CreditLedgerEntry;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Append-only ledger of the credit features of one customer: the entitlement credit balance, per feature. It is
 * not the currency credit balance of `customers->credits`.
 *
 * @phpstan-import-type ListCreditLedgerParams from \Hsrcpay\Params
 * @phpstan-import-type AdjustCreditLedgerParams from \Hsrcpay\Params
 */
final class CreditLedger extends AbstractResource
{
    /**
     * Newest first. Filter by the credit feature `feature` (lookup key).
     *
     * @param ListCreditLedgerParams $params
     *
     * @return Page<CreditLedgerEntry>
     */
    public function list(string $customerId, array $params = [], ?RequestOptions $options = null): Page
    {
        $path = '/v1/customers/'.$this->id($customerId, 'customerId').'/credit-ledger';
        $query = $this->toQuery($this->params($params, 'ListCreditLedger', 'customers.entitlements.creditLedger.list params'));

        return $this->paginate($path, $query, CreditLedgerEntry::class, $options);
    }

    /**
     * Manual correction of a credit feature balance. A negative `amount` draws on spendable lots and is refused when
     * they hold less. Repeating `idempotency_key` with the same amount returns the first result with `replayed: true`.
     *
     * @param AdjustCreditLedgerParams $params
     */
    public function adjust(string $customerId, array $params, ?RequestOptions $options = null): CreditAdjustment
    {
        $path = '/v1/customers/'.$this->id($customerId, 'customerId').'/credit-ledger/adjustments';
        [$query, $body] = $this->split($this->params($params, 'AdjustCreditLedger', 'customers.entitlements.creditLedger.adjust params'));

        return $this->object($this->request('POST', $path, $query, $options, true, $body), CreditAdjustment::class);
    }
}
