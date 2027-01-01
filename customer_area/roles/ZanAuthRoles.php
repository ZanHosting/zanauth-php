<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\roles;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\DeletionPreview;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\roles\_dto\RoleDetails;
use ZanHosting\ZanAuth\customer_area\roles\_dto\RoleRecord;
use ZanHosting\ZanAuth\customer_area\roles\_dto\RoleRestoreAnswer;
use ZanHosting\ZanAuth\customer_area\roles\_dto\RoleSearchAnswer;
use ZanHosting\ZanAuth\customer_area\roles\_dto\RolesOverview;
use ZanHosting\ZanAuth\customer_area\roles\_enum\RoleSortColumn;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about one solar system's roles. For what an app usually needs, take
 * ZanAuthCustomerArea.
 */
final readonly class ZanAuthRoles extends SolarSystemCalls
{
    /**
     * Create a role.
     *
     * @param string $roleName The role's name: letters, digits, _ and -.
     * @param bool|null $requiresTarget When enabled, this role can only be assigned on a specific target (such as a customer's company). This setting cannot be changed after the role is created.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     * @return int|CustomerAreaRefusal The new record's id.
     */
    public function create(
        string $roleName,
        ?bool $requiresTarget = null,
        ?string $idempotencyKey = null,
    ): int|CustomerAreaRefusal {
        $body = ['role_name' => $roleName];
        if ($requiresTarget !== null) {
            $body['requires_target'] = $requiresTarget;
        }
        return $this->sendForNewId(
            requestType: CurlRequestType::POST_JSON,
            path: '/roles',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
    }

    /**
     * Delete a role.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $roleId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/roles/{$roleId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Delete a deleted role permanently
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function deletePermanently(int $roleId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/roles/permanent_deletion/{$roleId}",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /** Show a role and the permissions it grants. */
    public function get(int $roleId): RoleRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/roles/{$roleId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : RoleRecord::fromAnswer(answer: $answer);
    }

    /**
     * Show the solar system's roles page, including recently deleted roles that can be restored. Active
     * roles are listed by the roles search.
     */
    public function getOverview(): RolesOverview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/roles');
        return $answer instanceof CustomerAreaRefusal ? $answer : RolesOverview::fromAnswer(answer: $answer);
    }

    /**
     * Search the solar system's roles.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param RoleSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param string|null $roleName Filter by part of the role's name.
     * @param list<string>|null $roleNames Only the roles with exactly these names, up to 100 of them. A program uses this to find the IDs of the roles it gives.
     */
    public function list(
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?RoleSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        ?string $roleName = null,
        ?array $roleNames = null,
    ): RoleSearchAnswer|CustomerAreaRefusal {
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
        if ($roleName !== null) {
            $body['role_name'] = $roleName;
        }
        if ($roleNames !== null) {
            $body['role_names'] = $roleNames;
        }
        $answer = $this->send(requestType: CurlRequestType::POST_JSON, path: '/roles/search', body: $body);
        return $answer instanceof CustomerAreaRefusal ? $answer : RoleSearchAnswer::fromAnswer(answer: $answer);
    }

    /** What deleting a deleted role permanently takes with it */
    public function previewPermanentDeletion(int $roleId): DeletionPreview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/roles/permanent_deletion/{$roleId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : DeletionPreview::fromAnswer(answer: $answer);
    }

    /**
     * Restore a role deleted within the undo window, along with its permissions and assignments.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function restore(int $roleId, ?string $idempotencyKey = null): RoleRestoreAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/roles/{$roleId}/restore",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : RoleRestoreAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Rename a role.
     *
     * @param string|null $roleName Use letters, digits, underscores (_), or hyphens (-). Null leaves it as it is.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function update(
        int $roleId,
        ?string $roleName = null,
        ?string $idempotencyKey = null,
    ): RoleDetails|CustomerAreaRefusal {
        $body = [];
        if ($roleName !== null) {
            $body['role_name'] = $roleName;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/roles/{$roleId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : RoleDetails::fromAnswer(answer: $answer);
    }
}
