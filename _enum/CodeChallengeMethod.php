<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\_enum;

use ZanHosting\ZanUtils\ZanUtils;
use function hash;
use function hash_equals;

/**
 * PKCE code challenge methods: S256 only (RFC 7636, RFC 9700 §2.1.1);
 * plain is insecure and ZanAuth does not accept it. Each case carries
 * its own transform, which an app makes its challenge with, ZanAuth
 * verifies with, and ZanAuth uses with an external provider.
 *
 * @internal
 */
enum CodeChallengeMethod: string
{
    case S256 = 'S256';

    /** The challenge a code verifier makes. */
    public function challenge(string $verifier): string
    {
        return match ($this) {
            self::S256 => ZanUtils::base64UrlEncode(
                data: hash(algo: 'sha256', data: $verifier, binary: true),
            ),
        };
    }

    /** Whether a code verifier is the one the challenge was made from. */
    public function verifies(string $challenge, string $verifier): bool
    {
        return hash_equals(
            known_string: $challenge,
            user_string: $this->challenge(verifier: $verifier),
        );
    }
}
