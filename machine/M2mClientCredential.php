<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\machine;

use SensitiveParameter;
use ZanHosting\ZanJwt\_interface\StatementSigner;

/**
 * The credential a program signs in with, of one of ZanAuth's three
 * kinds: a static key, sent to the API as it is; a client secret, traded
 * at the token endpoint over HTTP Basic; or a public key's client_id and
 * the signer that holds its private key (private_key_jwt).
 */
final readonly class M2mClientCredential
{
    private function __construct(
        public ?string $clientId,
        #[SensitiveParameter] public ?string $secret,
        public ?StatementSigner $signer,
    ) {}

    public static function staticKey(#[SensitiveParameter] string $key): self
    {
        return new self(clientId: null, secret: $key, signer: null);
    }

    public static function clientSecret(
        string $clientId,
        #[SensitiveParameter] string $secret,
    ): self {
        return new self(clientId: $clientId, secret: $secret, signer: null);
    }

    public static function signedStatement(
        string $clientId,
        StatementSigner $signer,
    ): self {
        return new self(clientId: $clientId, secret: null, signer: $signer);
    }

    /** Never the secret or the key that signs. */
    public function __debugInfo(): array
    {
        return [
            'clientId' => $this->clientId,
        ];
    }
}
