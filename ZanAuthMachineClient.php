<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth;

use JsonException;
use SensitiveParameter;
use Uri\InvalidUriException;
use ZanHosting\ZanAuth\_dto\HeldToken;
use ZanHosting\ZanAuth\machine\M2mClientCredential;
use ZanHosting\ZanAuth\machine\NodeTokenCache;
use ZanHosting\ZanCache\_interface\ZanCache;
use ZanHosting\ZanCache\ZanCacheDetector;
use ZanHosting\ZanCurl\_interface\DroppableAccessTokenSource;
use ZanHosting\ZanJwt\_interface\FallbackStatementSigner;
use ZanHosting\ZanJwt\ZanJwt;
use ZanHosting\ZanJwt\ZanJwtMinter;
use function hash;
use function is_int;
use function is_string;

/**
 * A program's side of ZanAuth: it gets an access token for one API (its
 * audience URN, `resource`, RFC 8707) with the program's credential,
 * keeps it in the cache, and gets the next one shortly before it expires,
 * one worker at a time while the others go on using the one they have
 * (NodeTokenCache). The cache is the one given, or the one
 * ZanCacheDetector finds; a shared one (Redis, Memcached) lets every
 * machine use the same token. A static key needs none of this: it is the
 * credential the API is sent.
 */
final readonly class ZanAuthMachineClient implements DroppableAccessTokenSource
{
    /** A token this close to its end is replaced. */
    private const int REFRESH_SECONDS = 20;

    /** How long a statement lives: under ZanAuth's one-minute limit. */
    private const int STATEMENT_SECONDS = 50;

    /** How long one worker holds the right to get the next token. */
    private const int LOCK_SECONDS = 10;

    /** A refused token is dropped at most once in this many seconds, so a steady refusal is not a new token for every call. */
    private const int DROP_SECONDS = 60;

    private const string JWT_BEARER_ASSERTION = 'urn:ietf:params:oauth:client-assertion-type:jwt-bearer';

    public function __construct(
        private ZanJwt $jwt,
        private string $issuer,
        private string $resource,
        private M2mClientCredential $credential,
        private int $httpTimeoutSec = 10,
        private ?ZanCache $cache = null,
        /** Whether the addresses it reaches (the issuer, the endpoint) must be public: true unless you pass false, for an issuer or endpoint of your own at an internal address. */ private bool $publicAddressesOnly = true,
    ) {}

    /**
     * The token to send the API now; null when none can be had.
     *
     * @throws JsonException|InvalidUriException
     */
    public function accessToken(): ?string
    {
        $credential = $this->credential;
        if ($credential->clientId === null) {
            return $credential->secret;
        }
        return $this->tokenCache(clientId: $credential->clientId)->token(
            mint: $this->newToken(...),
        );
    }

    /**
     * Forget `$token`, which the API refused although it had not ended,
     * so that the next accessToken() gets a new one from ZanAuth; a token
     * another worker has already put in its place is kept. At most once a
     * minute for everyone who shares the cache: an API that goes on
     * refusing, such as after this machine's access was taken away, is
     * sent the held token until then. A static key is never held, so there
     * is nothing to forget.
     */
    public function dropRefused(#[SensitiveParameter] string $token): void
    {
        $clientId = $this->credential->clientId;
        if ($clientId === null) {
            return;
        }
        $firstThisMinute = $this->cache()->add(
            key: $this->cacheKey(clientId: $clientId) . ':dropped',
            value: true,
            ttl: self::DROP_SECONDS,
        );
        if ($firstThisMinute) {
            $this->tokenCache(clientId: $clientId)->drop(token: $token);
        }
    }

    /** Where every worker of the node holds this credential's token for this API. */
    private function tokenCache(string $clientId): NodeTokenCache
    {
        return new NodeTokenCache(
            cache: $this->cache(),
            cacheKey: $this->cacheKey(clientId: $clientId),
            refreshSeconds: self::REFRESH_SECONDS,
            lockSeconds: self::LOCK_SECONDS,
        );
    }

    private function cache(): ZanCache
    {
        return $this->cache ?? ZanCacheDetector::detect();
    }

    /** The cache key of this credential's token for this API. */
    private function cacheKey(string $clientId): string
    {
        return 'zanauth_m2m:v2:'
            . hash(
                algo: 'sha256',
                data: $this->issuer
                    . "\0"
                    . $this->resource
                    . "\0"
                    . $clientId,
            );
    }

    /**
     * A token from the token endpoint, and when it ends.
     *
     * @throws JsonException|InvalidUriException
     */
    private function newToken(int $now): ?HeldToken
    {
        $doc = $this->jwt->getOpenIdConfiguration(
            issuer: $this->issuer,
            publicAddressesOnly: $this->publicAddressesOnly,
        );
        $tokenEndpoint = $doc?->token_endpoint;
        if (!is_string(value: $tokenEndpoint) || $tokenEndpoint === '') {
            return null;
        }
        $credential = $this->credential;
        $fields = [
            'grant_type' => 'client_credentials',
            'resource' => $this->resource,
        ];
        $basicUser = null;
        if ($credential->signer === null) {
            $basicUser = $credential->clientId;
        } else {
            $claims = [
                'iss' => $credential->clientId,
                'sub' => $credential->clientId,
                'aud' => $tokenEndpoint,
            ];
            $statement = ZanJwtMinter::mintTokenWith(
                signer: $credential->signer,
                keyId: null,
                claims: $claims,
                lifetimeSeconds: self::STATEMENT_SECONDS,
            );
            // A signer whose own way failed may name another, with its own algorithm and so its own header.
            $fallback =
                $statement === null
                && $credential->signer instanceof FallbackStatementSigner
                    ? $credential->signer->fallback()
                    : null;
            if ($fallback !== null) {
                $statement = ZanJwtMinter::mintTokenWith(
                    signer: $fallback,
                    keyId: null,
                    claims: $claims,
                    lifetimeSeconds: self::STATEMENT_SECONDS,
                );
            }
            if ($statement === null) {
                return null;
            }
            $fields['client_assertion_type'] = self::JWT_BEARER_ASSERTION;
            $fields['client_assertion'] = $statement;
        }
        $answer = new FormPost(publicAddressesOnly: $this->publicAddressesOnly)->send(
            url: $tokenEndpoint,
            fields: $fields,
            basicUser: $basicUser,
            basicPassword: $basicUser === null ? null : $credential->secret,
            timeoutSeconds: $this->httpTimeoutSec,
        );
        $accessToken = $answer->data['access_token'] ?? null;
        $expiresIn = $answer->data['expires_in'] ?? null;
        if (!is_string(value: $accessToken) || !is_int(value: $expiresIn)) {
            return null;
        }
        return new HeldToken(
            token: $accessToken,
            expiresAt: $now + $expiresIn,
        );
    }

    /** What var_dump() and print_r() show: never the credential or a token. */
    public function __debugInfo(): array
    {
        return [
            'issuer' => $this->issuer,
            'resource' => $this->resource,
            'httpTimeoutSec' => $this->httpTimeoutSec,
            'publicAddressesOnly' => $this->publicAddressesOnly,
        ];
    }
}
