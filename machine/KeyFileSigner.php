<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\machine;

use SensitiveParameter;
use ZanHosting\ZanCrypto\_enum\Algo;
use ZanHosting\ZanJwt\_interface\StatementSigner;
use function is_string;
use function openssl_pkey_get_private;
use function openssl_sign;

/**
 * Signs statements with a private key the program holds itself: a PEM
 * PKCS#8 Ed25519, P-256, P-384, RSA or ML-DSA key (ML-DSA in the seed form or
 * the expanded one, as OpenSSL 3.5 and later read them), the kind of the
 * credential it registered.
 */
final readonly class KeyFileSigner implements StatementSigner
{
    public function __construct(
        private Algo $algo,
        #[SensitiveParameter] private string $privateKeyPem,
    ) {}

    public function algo(): Algo
    {
        return $this->algo;
    }

    public function sign(string $signingInput): ?string
    {
        $key = openssl_pkey_get_private(private_key: $this->privateKeyPem);
        $signature = null;
        $signed =
            $key !== false
            && openssl_sign(
                data: $signingInput,
                signature: $signature,
                private_key: $key,
                // Ed25519 hashes inside its own signature, and ML-DSA signs the message itself; the others sign the digest their algorithm names (SHA-384 for P-384, else SHA-256).
                algorithm: $this->algo === Algo::EdDSA
                    ? 0
                    : $this->algo->opensslDigest(),
            );
        return $signed && is_string(value: $signature) ? $signature : null;
    }

    /** Never the private key. */
    public function __debugInfo(): array
    {
        return [
            'algo' => $this->algo,
        ];
    }
}
