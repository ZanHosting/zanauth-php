<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\custom_domains;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\custom_domains\_dto\CustomDomainsAnswer;
use ZanHosting\ZanAuth\customer_area\custom_domains\_dto\CustomDomainSearchAnswer;
use ZanHosting\ZanAuth\customer_area\custom_domains\_enum\CustomDomainSortColumn;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about one solar system's custom domains. For what an app usually needs,
 * take ZanAuthCustomerArea.
 */
final readonly class ZanAuthCustomDomains extends SolarSystemCalls
{
    /**
     * Check the status of custom domains currently being verified (polled every 5 seconds by the custom
     * domains page).
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function check(?string $idempotencyKey = null): CustomDomainsAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/custom_domains/check',
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : CustomDomainsAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Add a custom domain and start verifying it.
     *
     * @param string $hostname A hostname you own (up to 253 characters) for serving the solar system's sign-in pages once its DNS record is configured. Stored in lowercase; hostnames under ZanAuth's own domain are not allowed.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function create(string $hostname, ?string $idempotencyKey = null): CustomDomainsAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/custom_domains',
            body: ['hostname' => $hostname],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : CustomDomainsAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Remove a custom domain from the solar system.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $customDomainId, ?string $idempotencyKey = null): CustomDomainsAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/custom_domains/{$customDomainId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : CustomDomainsAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Search the solar system's custom domains.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param CustomDomainSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param string|null $hostname Filter by part of the hostname.
     */
    public function list(
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?CustomDomainSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        ?string $hostname = null,
    ): CustomDomainSearchAnswer|CustomerAreaRefusal {
        $body = [];
        if ($page !== null) {
            $body['page'] = $page;
        }
        if ($resultsPerPage !== null) {
            $body['results_per_page'] = $resultsPerPage;
        }
        if ($sortColumn !== null) {
            $body['sort_column'] = $sortColumn->value;
        }
        if ($sortDirection !== null) {
            $body['sort_direction'] = $sortDirection->value;
        }
        if ($hostname !== null) {
            $body['hostname'] = $hostname;
        }
        $answer = $this->send(requestType: CurlRequestType::POST_JSON, path: '/custom_domains/search', body: $body);
        return $answer instanceof CustomerAreaRefusal ? $answer : CustomDomainSearchAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Verify a custom domain. Once its DNS record points to the solar system, this reserves the hostname
     * for 30 minutes and verifies connectivity and its TLS certificate.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function verify(int $customDomainId, ?string $idempotencyKey = null): CustomDomainsAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/custom_domains/{$customDomainId}/verify",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : CustomDomainsAnswer::fromAnswer(answer: $answer);
    }
}
