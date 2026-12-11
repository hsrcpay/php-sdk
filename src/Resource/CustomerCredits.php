<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\CustomerCreditBalance;
use Hsrcpay\Model\CustomerCreditTransaction;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Currency credit of one customer (`customers->credits`): a balance per currency, moved by issue, apply and adjust.
 * This is not the per-feature entitlement credit of `customers->entitlements->creditLedger`. No `account_id`
 * anywhere: the customer id identifies the account.
 *
 * @phpstan-import-type ListCreditBalancesParams from \Hsrcpay\Params
 * @phpstan-import-type ListCreditTransactionsParams from \Hsrcpay\Params
 * @phpstan-import-type IssueCustomerCreditParams from \Hsrcpay\Params
 * @phpstan-import-type ApplyCustomerCreditParams from \Hsrcpay\Params
 * @phpstan-import-type AdjustCustomerCreditParams from \Hsrcpay\Params
 */
final class CustomerCredits extends AbstractResource
{
    /**
     * One balance per currency the customer holds credit in.
     *
     * @param ListCreditBalancesParams $params
     *
     * @return list<CustomerCreditBalance>
     */
    public function balance(string $customerId, array $params = [], ?RequestOptions $options = null): array
    {
        $query = $this->toQuery($this->params($params, 'ListCreditBalances', 'customers.credits.balance params'));

        return $this->listOf($this->request('GET', $this->path($customerId, 'balance'), $query, $options), CustomerCreditBalance::class);
    }

    /**
     * Newest first. Filter by `currency` or by transaction `type`.
     *
     * @param ListCreditTransactionsParams $params
     *
     * @return Page<CustomerCreditTransaction>
     */
    public function transactions(string $customerId, array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListCreditTransactions', 'customers.credits.transactions params'));

        return $this->paginate($this->path($customerId, 'transactions'), $query, CustomerCreditTransaction::class, $options);
    }

    /**
     * Grants credit, for example on a proration. `amount` must be positive.
     *
     * @param IssueCustomerCreditParams $params
     */
    public function issue(string $customerId, array $params, ?RequestOptions $options = null): CustomerCreditTransaction
    {
        $body = $this->params($params, 'IssueCustomerCredit', 'customers.credits.issue params');

        return $this->object($this->request('POST', $this->path($customerId, 'issue'), [], $options, true, $body), CustomerCreditTransaction::class);
    }

    /**
     * Applies available credit to a draft invoice of the customer, up to `max_amount` when given.
     *
     * @param ApplyCustomerCreditParams $params
     */
    public function apply(string $customerId, array $params, ?RequestOptions $options = null): CustomerCreditTransaction
    {
        $body = $this->params($params, 'ApplyCustomerCredit', 'customers.credits.apply params');

        return $this->object($this->request('POST', $this->path($customerId, 'apply'), [], $options, true, $body), CustomerCreditTransaction::class);
    }

    /**
     * Manual correction of a currency balance, up or down. Refused when it would overdraw the balance.
     *
     * @param AdjustCustomerCreditParams $params
     */
    public function adjust(string $customerId, array $params, ?RequestOptions $options = null): CustomerCreditTransaction
    {
        $body = $this->params($params, 'AdjustCustomerCredit', 'customers.credits.adjust params');

        return $this->object($this->request('POST', $this->path($customerId, 'adjust'), [], $options, true, $body), CustomerCreditTransaction::class);
    }

    private function path(string $customerId, string $action): string
    {
        return '/v1/customers/'.$this->id($customerId, 'customerId').'/credits/'.$action;
    }
}
