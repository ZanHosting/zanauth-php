<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * What the classes with the calls on the program's own account share: the connection they send through.
 * Its token is the program's own, asked for with the account page's address, the origin followed by
 * /account, as its resource.
 *
 * @internal
 */
abstract readonly class AccountCalls
{
    public function __construct(
        private CustomerAreaConnection $connection,
    ) {}

    /**
     * One call under the account page's path.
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
            path: '/account' . $path,
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
    }
}
