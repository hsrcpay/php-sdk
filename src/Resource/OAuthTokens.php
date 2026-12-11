<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\InstallationToken;

/**
 * The OAuth token endpoints. Use them through `Hsrcpay\OAuth\OAuth`.
 *
 * @internal
 */
final class OAuthTokens extends AbstractResource
{
    /**
     * `POST /v1/oauth/token`. Never retried: a repeated code or refresh token revokes the whole installation.
     *
     * @param array<string, string> $body
     */
    public function token(array $body): InstallationToken
    {
        return $this->object($this->request('POST', '/v1/oauth/token', [], null, true, $body, false, 0), InstallationToken::class);
    }

    /**
     * `POST /v1/oauth/revoke` (RFC 7009). Unknown tokens succeed too.
     *
     * @param array<string, string> $body
     */
    public function revoke(array $body): void
    {
        $this->sendVoid($this->request('POST', '/v1/oauth/revoke', [], null, true, $body));
    }
}
