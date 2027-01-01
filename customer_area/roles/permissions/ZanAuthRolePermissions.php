<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\roles\permissions;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\roles\permissions\_dto\GrantedPermissionSearchAnswer;
use ZanHosting\ZanAuth\customer_area\roles\permissions\_enum\GrantedPermissionSortColumn;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about the permissions of one solar system's roles. For what an app
 * usually needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthRolePermissions extends SolarSystemCalls
{
    /**
     * Grant a permission to a role.
     *
     * @param int $planetId ID of the planet (app) the permission belongs to, or null if none is selected yet.
     * @param int $resourceId ID of the planet's resource the permission belongs to, or null if none is selected yet.
     * @param int $permissionId ID of the permission (an action on that resource) the role grants, or null if none is selected yet. Must belong to the specified planet and resource.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function create(
        int $roleId,
        int $planetId,
        int $resourceId,
        int $permissionId,
        ?string $idempotencyKey = null,
    ): ?CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/roles/{$roleId}/permissions",
            body: [
                'planet_id' => (string)$planetId,
                'resource_id' => (string)$resourceId,
                'permission_id' => (string)$permissionId,
            ],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Remove a permission from a role.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $roleId, int $permissionId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/roles/{$roleId}/permissions/{$permissionId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Search the permissions a role grants.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param GrantedPermissionSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param string|null $resourceName Filter by part of the resource's name.
     * @param int|null $planetId Only permissions of this planet.
     */
    public function list(
        int $roleId,
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?GrantedPermissionSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        ?string $resourceName = null,
        ?int $planetId = null,
    ): GrantedPermissionSearchAnswer|CustomerAreaRefusal {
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
        if ($resourceName !== null) {
            $body['resource_name'] = $resourceName;
        }
        if ($planetId !== null) {
            $body['planet_id'] = (string)$planetId;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/roles/{$roleId}/permissions/search",
            body: $body,
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : GrantedPermissionSearchAnswer::fromAnswer(answer: $answer);
    }
}
