<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use SensitiveParameter;

/** A credential just added. */
final readonly class NewCredential
{
    /**
     * @param string|null $credential A new static key or client secret,
     *     shown only this once; null for a public key.
     */
    public function __construct(
        public int $clientId,
        #[SensitiveParameter] public ?string $credential,
    ) {}

    /** Never the new key or secret. */
    public function __debugInfo(): array
    {
        return [
            'clientId' => $this->clientId,
        ];
    }
}
