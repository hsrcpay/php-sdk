<?php

declare(strict_types=1);

namespace Hsrcpay\OAuth;

use Hsrcpay\ClientFactory;
use Hsrcpay\ClientOptions;
use Hsrcpay\Exception\ApiException;
use Hsrcpay\Exception\ConnectionException;
use Hsrcpay\Model\InstallationToken;
use Hsrcpay\Resource\OAuthTokens;

/**
 * OAuth for plugins and platform connectors installed on merchant accounts: authorization code with PKCE (S256),
 * token refresh and revocation.
 *
 * ```php
 * $oauth = new OAuth('hsrcpay_wordpress');
 * $pkce = Pkce::generate();
 * header('Location: '.$oauth->authorizeUrl($redirectUri, $pkce->challenge, $state));
 * // the merchant approves; your redirect URI receives ?code=...&state=...
 * $token = $oauth->exchangeCode($code, $pkce->verifier, $redirectUri);
 * $client = HsrcpayClient::withAccessToken($token->access_token);
 * ```
 *
 * The token endpoints authenticate the client by PKCE, plus the client secret for confidential clients; no API key
 * is sent. Token calls are never retried: a reused code or refresh token revokes the installation.
 */
final class OAuth
{
    /** Dashboard origin of the consent page unless the constructor says otherwise. */
    public const DEFAULT_DASHBOARD_URL = 'https://dashboard.hsrcpay.com';

    public readonly string $clientId;
    public readonly string $dashboardUrl;
    private readonly ?string $clientSecret;
    private readonly OAuthTokens $tokens;

    /**
     * @param string             $clientId     the client id, such as `hsrcpay_wordpress`
     * @param string|null        $clientSecret the secret of a confidential client; null for a public client
     * @param ClientOptions|null $options      `baseUrl` is the API origin; the other settings apply as for API calls
     * @param string             $dashboardUrl origin of the consent page
     *
     * @throws \InvalidArgumentException on an empty client id or secret, or an invalid dashboard URL
     */
    public function __construct(
        string $clientId,
        ?string $clientSecret = null,
        ?ClientOptions $options = null,
        string $dashboardUrl = self::DEFAULT_DASHBOARD_URL,
    ) {
        $this->clientId = self::required($clientId, 'clientId');
        $this->clientSecret = null === $clientSecret ? null : self::required($clientSecret, 'clientSecret');
        if (false === filter_var($dashboardUrl, \FILTER_VALIDATE_URL)) {
            throw new \InvalidArgumentException('dashboardUrl must be an absolute URL');
        }
        $this->dashboardUrl = rtrim($dashboardUrl, '/');
        $this->tokens = new OAuthTokens(ClientFactory::oauthHttp($options ?? new ClientOptions()));
    }

    /**
     * The consent page URL to send the merchant to.
     *
     * @param string      $redirectUri   where the merchant returns with `code` and `state`
     * @param string      $codeChallenge the S256 challenge, see `Pkce::challenge`
     * @param string      $state         an unguessable value you check on the redirect
     * @param string|null $shop          hosted platforms only: the store domain on the platform
     *
     * @throws \InvalidArgumentException when a required argument is empty
     */
    public function authorizeUrl(string $redirectUri, string $codeChallenge, string $state, ?string $shop = null): string
    {
        $query = [
            'client_id' => $this->clientId,
            'redirect_uri' => self::required($redirectUri, 'redirectUri'),
            'code_challenge' => self::required($codeChallenge, 'codeChallenge'),
            'code_challenge_method' => 'S256',
            'state' => self::required($state, 'state'),
        ];
        if (null !== $shop && '' !== trim($shop)) {
            $query['shop'] = trim($shop);
        }

        return $this->dashboardUrl.'/oauth/authorize?'.http_build_query($query, '', '&', \PHP_QUERY_RFC3986);
    }

    /**
     * Exchanges the code from the redirect for tokens (`POST /v1/oauth/token`, grant `authorization_code`). Codes
     * live 60 seconds and work once.
     *
     * @param string $code         the `code` query parameter of the redirect
     * @param string $codeVerifier the verifier of the challenge in the authorize URL
     * @param string $redirectUri  the same redirect URI as in the authorize URL
     *
     * @throws ApiException
     * @throws ConnectionException
     */
    public function exchangeCode(string $code, string $codeVerifier, string $redirectUri): InstallationToken
    {
        return $this->tokens->token($this->clientBody('authorization_code') + [
            'code' => self::required($code, 'code'),
            'code_verifier' => self::required($codeVerifier, 'codeVerifier'),
            'redirect_uri' => self::required($redirectUri, 'redirectUri'),
        ]);
    }

    /**
     * Trades a refresh token for new tokens (`POST /v1/oauth/token`, grant `refresh_token`). The old refresh token
     * stops working: store the new one before anything else. Using an old one again revokes the installation, so
     * never refresh the same token from two processes at once.
     *
     * @throws ApiException
     * @throws ConnectionException
     */
    public function refresh(string $refreshToken): InstallationToken
    {
        return $this->tokens->token($this->clientBody('refresh_token') + ['refresh_token' => self::required($refreshToken, 'refreshToken')]);
    }

    /**
     * Revokes the installation by one of its tokens (`POST /v1/oauth/revoke`, RFC 7009). Unknown tokens succeed too.
     *
     * @throws ApiException
     * @throws ConnectionException
     */
    public function revoke(string $token): void
    {
        $body = ['client_id' => $this->clientId];
        if (null !== $this->clientSecret) {
            $body['client_secret'] = $this->clientSecret;
        }
        $body['token'] = self::required($token, 'token');
        $this->tokens->revoke($body);
    }

    /** @return array<string, mixed> the secret masked, so the value is safe to log */
    public function __debugInfo(): array
    {
        return ['clientId' => $this->clientId, 'clientSecret' => null === $this->clientSecret ? null : '***', 'dashboardUrl' => $this->dashboardUrl];
    }

    /**
     * @return array<string, string>
     */
    private function clientBody(string $grantType): array
    {
        $body = ['grant_type' => $grantType, 'client_id' => $this->clientId];
        if (null !== $this->clientSecret) {
            $body['client_secret'] = $this->clientSecret;
        }

        return $body;
    }

    private static function required(string $value, string $name): string
    {
        $value = trim($value);
        if ('' === $value) {
            throw new \InvalidArgumentException("{$name} is required");
        }

        return $value;
    }
}
