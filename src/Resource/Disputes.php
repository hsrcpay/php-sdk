<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\Dispute;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Disputes (chargebacks) raised by issuers.
 *
 * @phpstan-import-type ListDisputesParams from \Hsrcpay\Params
 * @phpstan-import-type RetrieveDisputeParams from \Hsrcpay\Params
 * @phpstan-import-type UpdateDisputeParams from \Hsrcpay\Params
 * @phpstan-import-type AcceptDisputeParams from \Hsrcpay\Params
 * @phpstan-import-type CreateTestDisputeParams from \Hsrcpay\Params
 * @phpstan-import-type CloseTestDisputeParams from \Hsrcpay\Params
 */
final class Disputes extends AbstractResource
{
    /**
     * @param ListDisputesParams $params
     *
     * @return Page<Dispute>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListDisputes', 'disputes.list params'));

        return $this->paginate('/v1/disputes', $query, Dispute::class, $options);
    }

    /**
     * @param RetrieveDisputeParams $params
     */
    public function retrieve(string $disputeId, array $params = [], ?RequestOptions $options = null): Dispute
    {
        $query = $this->toQuery($this->params($params, 'RetrieveDispute', 'disputes.retrieve params'));

        return $this->object($this->request('GET', '/v1/disputes/'.$this->id($disputeId, 'disputeId'), $query, $options), Dispute::class);
    }

    /**
     * Saves evidence and metadata while the dispute needs a response. Evidence fields merge and an empty string
     * clears one. With `submit: true` the evidence goes to the issuer. Answers 409 `dispute_evidence_window_closed`
     * after the due date, `dispute_not_awaiting_response` once submitted, and 400 `dispute_evidence_missing` when
     * submitting without evidence (read `ApiException::$errorCode`).
     *
     * @param UpdateDisputeParams $params
     */
    public function update(string $disputeId, array $params, ?RequestOptions $options = null): Dispute
    {
        $path = '/v1/disputes/'.$this->id($disputeId, 'disputeId');
        [$query, $body] = $this->split($this->params($params, 'UpdateDispute', 'disputes.update params'));

        return $this->object($this->request('PATCH', $path, $query, $options, true, $body), Dispute::class);
    }

    /**
     * Concedes without evidence. The dispute closes as `lost` and cannot be reopened.
     *
     * @param AcceptDisputeParams $params
     */
    public function accept(string $disputeId, array $params = [], ?RequestOptions $options = null): Dispute
    {
        $path = '/v1/disputes/'.$this->id($disputeId, 'disputeId').'/accept';
        $query = $this->toQuery($this->params($params, 'AcceptDispute', 'disputes.accept params'));

        return $this->object($this->request('POST', $path, $query, $options, true, []), Dispute::class);
    }

    /**
     * Opens a dispute on a captured payment so dispute handling can be rehearsed. Test keys only: a live key gets
     * 403 `dispute_test_mode_only`. One open dispute per charge (409 `dispute_already_open`).
     *
     * @param CreateTestDisputeParams $params
     */
    public function createTest(array $params, ?RequestOptions $options = null): Dispute
    {
        [$query, $body] = $this->split($this->params($params, 'CreateTestDispute', 'disputes.createTest params'));

        return $this->object($this->request('POST', '/v1/disputes', $query, $options, true, $body), Dispute::class);
    }

    /**
     * Plays the issuer's decision on an open test dispute. Test keys only.
     *
     * @param CloseTestDisputeParams $params
     */
    public function closeTest(string $disputeId, array $params, ?RequestOptions $options = null): Dispute
    {
        $path = '/v1/disputes/'.$this->id($disputeId, 'disputeId').'/close';
        [$query, $body] = $this->split($this->params($params, 'CloseTestDispute', 'disputes.closeTest params'));

        return $this->object($this->request('POST', $path, $query, $options, true, $body), Dispute::class);
    }
}
