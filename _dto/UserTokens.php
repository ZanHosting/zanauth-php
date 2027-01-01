<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\_dto;

use SensitiveParameter;

/**
 * Verified user tokens held by the client, which keeps them in its token
 * store: the ID token until idExpiresAt and the access token until
 * accessExpiresAt (each follows its own token, never linked), and the
 * refresh token until sessionExp, kept again only when sessionExp is not
 * null; null means no rotation happened, so the stored one stays as it was.
 */
final readonly class UserTokens
{
    public function __construct(
        public IdTokenClaims $id,
        public AccessTokenClaims $access,
        #[SensitiveParameter] public string $idJwt,
        #[SensitiveParameter] public string $accessJwt,
        #[SensitiveParameter] public string $refreshToken,
        public int $idExpiresAt,
        public int $accessExpiresAt,
        public ?int $sessionExp,
    ) {}

    /** Never the tokens themselves. */
    public function __debugInfo(): array
    {
        return [
            'id' => $this->id,
            'access' => $this->access,
            'idExpiresAt' => $this->idExpiresAt,
            'accessExpiresAt' => $this->accessExpiresAt,
            'sessionExp' => $this->sessionExp,
        ];
    }
}
