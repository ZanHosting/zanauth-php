<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * What the classes with one solar system's calls share: which solar system, and the connection they send through.
 *
 * @internal
 */
abstract readonly class SolarSystemCalls
{
    public function __construct(
        private CustomerAreaConnection $connection,
        private int $galaxyId,
        private int $solarSystemId,
    ) {}

    /**
     * One call under the solar system's path.
     *
     * @param array<string, mixed>|null $body
     *
     * @return array<string, mixed>|CustomerAreaRefusal
     */
    final protected function send(
        CurlRequestType $requestType,
        string $path,
        #[SensitiveParameter] ?array $body = null,
        ?string $idempotencyKey = null,
    ): array|CustomerAreaRefusal {
        return $this->connection->send(
            requestType: $requestType,
            path: "/galaxies/{$this->galaxyId}/solar_systems/{$this->solarSystemId}" . $path,
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
    }

    /**
     * One such call that makes something: the new record's id.
     *
     * @param array<string, mixed>|null $body
     */
    final protected function sendForNewId(
        CurlRequestType $requestType,
        string $path,
        #[SensitiveParameter] ?array $body = null,
        ?string $idempotencyKey = null,
    ): int|CustomerAreaRefusal {
        return $this->connection->sendForNewId(
            requestType: $requestType,
            path: "/galaxies/{$this->galaxyId}/solar_systems/{$this->solarSystemId}" . $path,
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
    }
}
