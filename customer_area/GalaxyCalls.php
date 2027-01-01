<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * What the classes with one galaxy's calls share: which galaxy, and the connection they send through.
 *
 * @internal
 */
abstract readonly class GalaxyCalls
{
    public function __construct(
        private CustomerAreaConnection $connection,
        private int $galaxyId,
    ) {}

    /**
     * One call under the galaxy's path.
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
            path: "/galaxies/{$this->galaxyId}" . $path,
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
    }

    /** One of the galaxy's calls that ZanAuth answers with a redirect. */
    final protected function sendForRedirect(
        CurlRequestType $requestType,
        string $path,
    ): string|CustomerAreaRefusal {
        return $this->connection->sendForRedirect(
            requestType: $requestType,
            path: "/galaxies/{$this->galaxyId}" . $path,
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
            path: "/galaxies/{$this->galaxyId}" . $path,
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
    }
}
