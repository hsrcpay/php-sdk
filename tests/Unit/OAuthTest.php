<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Unit;

use GuzzleHttp\Psr7\Response;
use Hsrcpay\Exception\ApiException;
use Hsrcpay\Exception\ConnectionException;
use Hsrcpay\Exception\ValidationException;
use Hsrcpay\HsrcpayClient;
use Hsrcpay\OAuth\OAuth;
use Hsrcpay\OAuth\Pkce;
use Hsrcpay\Tests\Support\Fixtures;
use Hsrcpay\Tests\Support\MockHttpClient;
use Hsrcpay\Tests\Support\TestClient;
use PHPUnit\Framework\TestCase;

final class OAuthTest extends TestCase
{
    private const ACCESS_TOKEN = 'eyJhbGciOiJIUzI1NiIsInR5cCI6Imluc3Qrand0In0.eyJzdWIiOiJpbnN0XzEifQ.c2ln';

    /** @return array<string, mixed> */
    private static function token(): array
    {
        return [
            'object' => 'installation_token',
            'access_token' => self::ACCESS_TOKEN,
            'token_type' => 'Bearer',
            'expires_in' => 900,
            'refresh_token' => 'hsrt_new',
            'installation_id' => 'inst_1',
            'accounts' => [['account_id' => 'ac_1', 'permissions' => ['payment' => ['create', 'read']]]],
        ];
    }

    private static function oauth(MockHttpClient $http, ?string $secret = null): OAuth
    {
        return new OAuth('hsrcpay_wordpress', $secret, TestClient::options($http), 'https://dashboard.test/');
    }

    public function testPkceMatchesTheRfc7636Example(): void
    {
        // RFC 7636 appendix B.
        $pkce = Pkce::fromVerifier('dBjftJeZ4CVP-mB92K27uhbUJU1p1r_wW1gFWFOEjXk');

        self::assertSame('E9Melhoa2OwvFrEMTJguCHaoeK1t8URWbuGJSstw-cM', $pkce->challenge);
        self::assertSame('***', $pkce->__debugInfo()['verifier']);
    }

    public function testGeneratedPkceIsUrlSafeAndFresh(): void
    {
        $a = Pkce::generate();
        $b = Pkce::generate();

        self::assertMatchesRegularExpression('/^[A-Za-z0-9_-]{43}$/', $a->verifier);
        self::assertSame(Pkce::challengeOf($a->verifier), $a->challenge);
        self::assertNotSame($a->verifier, $b->verifier);
    }

    public function testPkceRejectsAShortVerifier(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Pkce::fromVerifier('short');
    }

    public function testAuthorizeUrl(): void
    {
        $url = self::oauth(new MockHttpClient())->authorizeUrl('https://shop.test/wp-admin/admin.php?page=hsrcpay&x=1', 'chal', 'st 1');

        self::assertSame(
            'https://dashboard.test/oauth/authorize?client_id=hsrcpay_wordpress&redirect_uri=https%3A%2F%2Fshop.test%2Fwp-admin%2Fadmin.php%3Fpage%3Dhsrcpay%26x%3D1&code_challenge=chal&code_challenge_method=S256&state=st%201',
            $url,
        );
    }

    public function testExchangeCodeSendsNoCredentialAndIsNotRetried(): void
    {
        $http = new MockHttpClient(new Response(503), MockHttpClient::ok(self::token()));

        try {
            self::oauth($http)->exchangeCode('hsac_1', 'verifier', 'https://shop.test/cb');
            self::fail('expected the 503');
        } catch (ApiException $error) {
            self::assertSame(503, $error->status);
        }

        self::assertCount(1, $http->requests);
        $request = $http->last();
        self::assertSame('POST', $request->getMethod());
        self::assertSame('https://api.test/v1/oauth/token', (string) $request->getUri());
        self::assertFalse($request->hasHeader('Authorization'));
        self::assertSame(
            ['grant_type' => 'authorization_code', 'client_id' => 'hsrcpay_wordpress', 'code' => 'hsac_1', 'code_verifier' => 'verifier', 'redirect_uri' => 'https://shop.test/cb'],
            $http->lastJson(),
        );
    }

    public function testRefreshReturnsTheTokens(): void
    {
        $http = new MockHttpClient(MockHttpClient::ok(self::token()));

        $token = self::oauth($http, 'secret')->refresh('hsrt_old');

        self::assertSame(['grant_type' => 'refresh_token', 'client_id' => 'hsrcpay_wordpress', 'client_secret' => 'secret', 'refresh_token' => 'hsrt_old'], $http->lastJson());
        self::assertSame(self::ACCESS_TOKEN, $token['access_token']);
        self::assertSame(900, $token['expires_in']);
        self::assertSame('hsrt_new', $token['refresh_token']);
        self::assertSame('ac_1', $token['accounts'][0]['account_id']);
    }

    public function testRefusesAnAnswerWithoutTokens(): void
    {
        $this->expectException(ConnectionException::class);
        self::oauth(new MockHttpClient(MockHttpClient::ok(['object' => 'installation_token'])))->refresh('hsrt_old');
    }

    public function testRevoke(): void
    {
        $http = new MockHttpClient(MockHttpClient::ok(['success' => true]));

        self::oauth($http)->revoke('hsrt_1');

        self::assertSame('https://api.test/v1/oauth/revoke', (string) $http->last()->getUri());
        self::assertSame(['client_id' => 'hsrcpay_wordpress', 'token' => 'hsrt_1'], $http->lastJson());
    }

    public function testAccessTokenClientSendsTheTokenAndTheAccount(): void
    {
        $http = new MockHttpClient(MockHttpClient::ok(Fixtures::get('payment')));
        $client = HsrcpayClient::withAccessToken(self::ACCESS_TOKEN, TestClient::options($http, 0));

        $client->payments->retrieve('pay_1', ['account_id' => 'ac_1']);

        self::assertSame('Bearer '.self::ACCESS_TOKEN, $http->last()->getHeaderLine('Authorization'));
        self::assertSame('https://api.test/v1/payments/pay_1?account_id=ac_1', (string) $http->last()->getUri());
    }

    public function testAccessTokenClientRefusesApiKeys(): void
    {
        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('accessToken is an API key');
        HsrcpayClient::withAccessToken('sk_test_1');
    }

    public function testRejectsAnEmptyClientId(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('clientId is required');
        new OAuth(' ');
    }
}
