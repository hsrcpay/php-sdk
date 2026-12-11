<?php

declare(strict_types=1);

namespace Hsrcpay\OAuth;

/**
 * A PKCE pair (RFC 7636, S256): keep `verifier` on your server and send `challenge` in the authorize URL.
 *
 * ```php
 * $pkce = Pkce::generate();
 * $url = $oauth->authorizeUrl($redirectUri, $pkce->challenge, $state);
 * // later, on the redirect:
 * $token = $oauth->exchangeCode($code, $pkce->verifier, $redirectUri);
 * ```
 */
final class Pkce
{
    private const VERIFIER_BYTES = 32;

    private function __construct(
        /** The code verifier, 43 URL-safe characters. Secret: store it server-side only. */
        public readonly string $verifier,
        /** The S256 challenge of the verifier. */
        public readonly string $challenge,
    ) {
    }

    /** A new pair from `random_bytes`. */
    public static function generate(): self
    {
        return self::fromVerifier(self::base64Url(random_bytes(self::VERIFIER_BYTES)));
    }

    /**
     * The pair of a known verifier, such as one read back from storage.
     *
     * @throws \InvalidArgumentException when the verifier is not 43 to 128 unreserved characters (RFC 7636 section 4.1)
     */
    public static function fromVerifier(string $verifier): self
    {
        if (1 !== preg_match('/^[A-Za-z0-9\-._~]{43,128}$/', $verifier)) {
            throw new \InvalidArgumentException('verifier must be 43 to 128 characters of [A-Za-z0-9-._~]');
        }

        return new self($verifier, self::challengeOf($verifier));
    }

    /** The S256 challenge of `$verifier`: base64url of its SHA-256, without padding. */
    public static function challengeOf(string $verifier): string
    {
        return self::base64Url(hash('sha256', $verifier, true));
    }

    /** @return array{verifier: string, challenge: string} the verifier masked, so the value is safe to log */
    public function __debugInfo(): array
    {
        return ['verifier' => '***', 'challenge' => $this->challenge];
    }

    private static function base64Url(string $bytes): string
    {
        return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
    }
}
