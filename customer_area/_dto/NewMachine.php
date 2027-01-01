<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use SensitiveParameter;

/**
 * A machine just created, a service in ZanAuth's words: its being id and
 * the first static key ZanAuth makes with every service, shown only this
 * once, with the client_id it goes with.
 */
final readonly class NewMachine
{
    public function __construct(
        public int $beingId,
        public int $clientId,
        #[SensitiveParameter] public string $credential,
    ) {}

    /** Never the new key. */
    public function __debugInfo(): array
    {
        return [
            'beingId' => $this->beingId,
            'clientId' => $this->clientId,
        ];
    }
}
