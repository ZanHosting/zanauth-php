<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * What the classes of calls that name no galaxy beforehand share: the connection they send through.
 *
 * @internal
 */
abstract readonly class CustomerAreaCalls
{
    public function __construct(
        private CustomerAreaConnection $connection,
    ) {}

    /**
     * One call.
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
            path: $path,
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
            path: $path,
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
    }
}
