<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\subdomains;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanAuth\customer_area\subdomains\_dto\DomainsAnswer;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about one solar system's subdomains. For what an app usually needs, take
 * ZanAuthCustomerArea.
 */
final readonly class ZanAuthSubdomains extends SolarSystemCalls
{
    /**
     * Add another subdomain for the solar system.
     *
     * @param string $subdomain Subdomain prefix (such as your-organization) using letters, digits, and hyphens. The solar system's sign-in pages will be served at this address under ZanAuth's domain, in addition to its other subdomains.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function create(string $subdomain, ?string $idempotencyKey = null): DomainsAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/subdomains',
            body: ['subdomain' => $subdomain],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : DomainsAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Remove a subdomain from the solar system.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $subdomainId, ?string $idempotencyKey = null): DomainsAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/subdomains/{$subdomainId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : DomainsAnswer::fromAnswer(answer: $answer);
    }
}
