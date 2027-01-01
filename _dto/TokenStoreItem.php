<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\_enum\TokenStoreEntry;

/** One value a token store keeps, until its Unix time `expiresAt`. */
final readonly class TokenStoreItem
{
    public function __construct(
        public TokenStoreEntry $entry,
        #[SensitiveParameter] public string $value,
        public int $expiresAt,
    ) {}

    /** Never the value. */
    public function __debugInfo(): array
    {
        return [
            'entry' => $this->entry,
            'expiresAt' => $this->expiresAt,
        ];
    }
}
