<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\email_domains;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\email_domains\_dto\EmailDomainLine;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\email_domains\_dto\EmailDomainSearchAnswer;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\email_domains\_enum\EmailDomainSortColumn;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about the email domains of one solar system's sign in providers. For
 * what an app usually needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthSignInProviderEmailDomains extends SolarSystemCalls
{
    /**
     * Add an email domain to this connection and get the TXT record to verify it.
     *
     * @param string $domain An email domain used by your solar system, such as example.com. Subdomains are also covered.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function create(
        int $connectionId,
        string $domain,
        ?string $idempotencyKey = null,
    ): EmailDomainLine|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/sign_in_providers/{$connectionId}/email_domains",
            body: ['domain' => $domain],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : EmailDomainLine::fromAnswer(answer: $answer);
    }

    /**
     * Stop trusting email addresses in a domain for this connection.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $connectionId, int $domainId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/sign_in_providers/{$connectionId}/email_domains/{$domainId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Search the email domains of a sign-in provider connection.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param EmailDomainSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param string|null $domain Filter by part of the domain, such as acme.
     */
    public function list(
        int $connectionId,
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?EmailDomainSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        ?string $domain = null,
    ): EmailDomainSearchAnswer|CustomerAreaRefusal {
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
        if ($domain !== null) {
            $body['domain'] = $domain;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/sign_in_providers/{$connectionId}/email_domains/search",
            body: $body,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : EmailDomainSearchAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Check an email domain's DNS for the verification TXT record. Once found, email addresses in that
     * domain from this connection are treated as verified.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function verify(
        int $connectionId,
        int $domainId,
        ?string $idempotencyKey = null,
    ): EmailDomainLine|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/sign_in_providers/{$connectionId}/email_domains/{$domainId}/verify",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : EmailDomainLine::fromAnswer(answer: $answer);
    }
}
