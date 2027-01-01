<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\_dto;

use SensitiveParameter;
use function is_array;
use function is_int;
use function is_string;

/**
 * An access token a node holds for its workers, and when it ends, in seconds since the Unix epoch.
 *
 * @internal
 */
final readonly class HeldToken
{
    public function __construct(
        #[SensitiveParameter] public string $token,
        public int $expiresAt,
    ) {}

    /**
     * The token as a cache keeps it: plain values only, which every cache
     * can hold.
     *
     * @return array{token: string, expiresAt: int}
     */
    public function toArray(): array
    {
        return ['token' => $this->token, 'expiresAt' => $this->expiresAt];
    }

    /** The token a cache kept (toArray()); null when it is not one. */
    public static function fromArray(#[SensitiveParameter] mixed $kept): ?self
    {
        if (!is_array(value: $kept)) {
            return null;
        }
        $token = $kept['token'] ?? null;
        $expiresAt = $kept['expiresAt'] ?? null;
        return is_string(value: $token) && is_int(value: $expiresAt)
            ? new self(token: $token, expiresAt: $expiresAt)
            : null;
    }

    /** Never the token. */
    public function __debugInfo(): array
    {
        return [
            'expiresAt' => $this->expiresAt,
        ];
    }
}
