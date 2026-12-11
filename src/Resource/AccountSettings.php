<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Exception\ValidationException;
use Hsrcpay\Model\AccountSettings as AccountSettingsModel;
use Hsrcpay\Model\SettingsAuditEntry;
use Hsrcpay\RequestOptions;

/**
 * Typed settings of an account, for the active mode (live or sandbox).
 *
 * @phpstan-import-type UpdateAccountSettingsParams from \Hsrcpay\Params
 * @phpstan-import-type ListSettingsAuditParams from \Hsrcpay\Params
 */
final class AccountSettings extends AbstractResource
{
    /** Settings a secret key cannot change. Change them in the dashboard. */
    public const SENSITIVE_SETTING_KEYS = [
        'routing.decline_class_overrides',
        'routing.three_ds_verified_non_secure_fallback',
        'payments.auto_reverse_duplicate_success',
        'card_data.cache_ttl',
    ];

    /** Every setting with its effective value, default and constraints for the active mode (live or sandbox). */
    public function retrieve(string $accountId, ?RequestOptions $options = null): AccountSettingsModel
    {
        return $this->object($this->request('GET', $this->path($accountId), [], $options), AccountSettingsModel::class);
    }

    /**
     * All-or-nothing. A secret key cannot change `sensitive` settings (refused before the request).
     *
     * @param UpdateAccountSettingsParams $params
     */
    public function update(string $accountId, array $params, ?RequestOptions $options = null): AccountSettingsModel
    {
        $label = 'account.settings.update params';
        $body = $this->params($params, 'UpdateAccountSettings', $label);
        if (!\is_array($body['changes'])) {
            throw new ValidationException($label, ['changes: expected an object']);
        }
        $issues = [];
        foreach (array_keys($body['changes']) as $key) {
            if (\in_array($key, self::SENSITIVE_SETTING_KEYS, true)) {
                $issues[] = "changes.{$key}: is a sensitive setting and cannot be changed with an API key";
            }
        }
        if ([] !== $issues) {
            throw new ValidationException($label, $issues);
        }
        foreach (['changes', 'expected'] as $key) {
            if (isset($body[$key]) && [] === $body[$key]) {
                $body[$key] = new \stdClass();
            }
        }

        return $this->object($this->request('PATCH', $this->path($accountId), [], $options, true, $body), AccountSettingsModel::class);
    }

    /**
     * Newest first. Returns a plain list, not a page.
     *
     * @param ListSettingsAuditParams $params
     *
     * @return list<SettingsAuditEntry>
     */
    public function audit(string $accountId, array $params = [], ?RequestOptions $options = null): array
    {
        $query = $this->toQuery($this->params($params, 'ListSettingsAudit', 'account.settings.audit params'));

        return $this->listOf($this->request('GET', $this->path($accountId).'/audit', $query, $options), SettingsAuditEntry::class);
    }

    private function path(string $accountId): string
    {
        return '/v1/accounts/'.$this->id($accountId, 'accountId').'/settings';
    }
}
