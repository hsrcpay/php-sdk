{{ header }}

namespace Hsrcpay\OAuth;

use Hsrcpay\Exception\ApiException;
use Hsrcpay\Exception\ConnectionException;
use Hsrcpay\Internal\HttpClient;
use Hsrcpay\Internal\Request;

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
 * $client = HsrcpayClient::withAccessToken($token['access_token']);
 * ```
 *
 * The token endpoints authenticate the client by PKCE, plus the client secret for confidential clients; no API key
 * is sent. Token calls are never retried: a reused code or refresh token revokes the installation.
 *
 * @phpstan-import-type ClientOptions from HttpClient
 *
 * `access_token` is the credential of `HsrcpayClient::withAccessToken` and lives `expires_in` seconds. `refresh_token`
 * works once. `accounts` are the accounts the installation can act on.
 *
 * @phpstan-type InstallationToken array{
 *     object: string,
 *     access_token: string,
 *     token_type: string,
 *     expires_in: int,
 *     refresh_token: string,
 *     installation_id: string,
 *     accounts: list<array{account_id: string, ...}>,
 *     ...
 * }
 */
final class OAuth
{
    /** Dashboard origin of the consent page unless the constructor says otherwise. */
    public const DEFAULT_DASHBOARD_URL = 'https://dashboard.hsrcpay.com';

    public readonly string $clientId;
    public readonly string $dashboardUrl;
    private readonly ?string $clientSecret;
    private readonly HttpClient $http;

    /**
     * @param string $clientId the client id, such as `hsrcpay_wordpress`
     * @param string|null $clientSecret the secret of a confidential client; null for a public client
     * @param ClientOptions $options the options of the API clients; `base_url` is the API origin
     * @param string $dashboardUrl origin of the consent page
     *
     * @throws \InvalidArgumentException on an empty client id or secret, or an invalid dashboard URL
     */
    public function __construct(
        string $clientId,
        ?string $clientSecret = null,
        array $options = [],
        string $dashboardUrl = self::DEFAULT_DASHBOARD_URL,
    ) {
        $this->clientId = self::required($clientId, 'clientId');
        $this->clientSecret = null === $clientSecret ? null : self::required($clientSecret, 'clientSecret');
        if (false === filter_var($dashboardUrl, \FILTER_VALIDATE_URL)) {
            throw new \InvalidArgumentException('dashboardUrl must be an absolute URL');
        }
        $this->dashboardUrl = rtrim($dashboardUrl, '/');
        $this->http = new HttpClient('', $options);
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
     * @return InstallationToken
     *
     * @throws ApiException
     * @throws ConnectionException
     */
    public function exchangeCode(string $code, string $codeVerifier, string $redirectUri): array
    {
        return $this->token($this->clientBody('authorization_code') + [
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
     * @return InstallationToken
     *
     * @throws ApiException
     * @throws ConnectionException
     */
    public function refresh(string $refreshToken): array
    {
        return $this->token($this->clientBody('refresh_token') + ['refresh_token' => self::required($refreshToken, 'refreshToken')]);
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
        $this->http->void(new Request('POST', '/v1/oauth/revoke', [], $body, true), null);
    }

    /** @return array<string, mixed> the secret masked, so the value is safe to log */
    public function __debugInfo(): array
    {
        return ['clientId' => $this->clientId, 'clientSecret' => null === $this->clientSecret ? null : '***', 'dashboardUrl' => $this->dashboardUrl];
    }

    /**
     * @param array<string, string> $body
     *
     * @return InstallationToken
     */
    private function token(array $body): array
    {
        $token = $this->http->data(new Request('POST', '/v1/oauth/token', [], $body, true, false, false), null);
        if (!\is_array($token) || !\is_string($token['access_token'] ?? null) || !\is_string($token['refresh_token'] ?? null) || !\is_int($token['expires_in'] ?? null)) {
            throw new ConnectionException('The token endpoint answered without tokens');
        }

        /** @var InstallationToken $token */
        return $token;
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
