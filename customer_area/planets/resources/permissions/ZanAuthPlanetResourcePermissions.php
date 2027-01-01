<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\resources\permissions;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\planets\resources\permissions\_dto\ResourcePermissionSearchAnswer;
use ZanHosting\ZanAuth\customer_area\planets\resources\permissions\_enum\ResourcePermissionSortColumn;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about the permissions of one solar system's planets resources. For what
 * an app usually needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthPlanetResourcePermissions extends SolarSystemCalls
{
    /**
     * Create a permission on a resource for an action.
     *
     * @param string $action Letters, digits, _ and -.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function create(
        int $planetId,
        int $resourceId,
        string $action,
        ?string $idempotencyKey = null,
    ): ?CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/planets/{$planetId}/resources/{$resourceId}/permissions",
            body: ['action' => $action],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Search a resource's permissions.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param ResourcePermissionSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param string|null $action Filter by part of the action.
     */
    public function list(
        int $planetId,
        int $resourceId,
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?ResourcePermissionSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        ?string $action = null,
    ): ResourcePermissionSearchAnswer|CustomerAreaRefusal {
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
        if ($action !== null) {
            $body['action'] = $action;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/planets/{$planetId}/resources/{$resourceId}/permissions/search",
            body: $body,
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : ResourcePermissionSearchAnswer::fromAnswer(answer: $answer);
    }
}
