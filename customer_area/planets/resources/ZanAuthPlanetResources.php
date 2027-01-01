<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\resources;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\DeletionPreview;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\planets\resources\_dto\PlanetResourcesOverview;
use ZanHosting\ZanAuth\customer_area\planets\resources\_dto\ResourceName;
use ZanHosting\ZanAuth\customer_area\planets\resources\_dto\ResourceRecord;
use ZanHosting\ZanAuth\customer_area\planets\resources\_dto\ResourceRestoreAnswer;
use ZanHosting\ZanAuth\customer_area\planets\resources\_dto\ResourceSearchAnswer;
use ZanHosting\ZanAuth\customer_area\planets\resources\_enum\ResourceSortColumn;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about the resources of one solar system's planets. For what an app
 * usually needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthPlanetResources extends SolarSystemCalls
{
    /**
     * Create a protected resource for the planet along with its first permission.
     *
     * @param string $resourceName The resource's name: letters, digits, _ and -.
     * @param string $action Letters, digits, _ and -.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     * @return int|CustomerAreaRefusal The new record's id.
     */
    public function create(
        int $planetId,
        string $resourceName,
        string $action,
        ?string $idempotencyKey = null,
    ): int|CustomerAreaRefusal {
        return $this->sendForNewId(
            requestType: CurlRequestType::POST_JSON,
            path: "/planets/{$planetId}/resources",
            body: ['resource_name' => $resourceName, 'action' => $action],
            idempotencyKey: $idempotencyKey,
        );
    }

    /**
     * Delete a resource and its permissions.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $planetId, int $resourceId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/planets/{$planetId}/resources/{$resourceId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Delete a deleted API resource permanently
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function deletePermanently(
        int $planetId,
        int $resourceId,
        ?string $idempotencyKey = null,
    ): ?CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/planets/{$planetId}/resources/permanent_deletion/{$resourceId}",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /** Show a resource and its permissions. */
    public function get(int $planetId, int $resourceId): ResourceRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/planets/{$planetId}/resources/{$resourceId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : ResourceRecord::fromAnswer(answer: $answer);
    }

    /** Show the planet's resources. */
    public function getOverview(int $planetId): PlanetResourcesOverview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/planets/{$planetId}/resources");
        return $answer instanceof CustomerAreaRefusal ? $answer : PlanetResourcesOverview::fromAnswer(answer: $answer);
    }

    /**
     * Search the planet's resources.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param ResourceSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param string|null $name Filter by part of the resource's name.
     */
    public function list(
        int $planetId,
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?ResourceSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        ?string $name = null,
    ): ResourceSearchAnswer|CustomerAreaRefusal {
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
        if ($name !== null) {
            $body['name'] = $name;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/planets/{$planetId}/resources/search",
            body: $body,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : ResourceSearchAnswer::fromAnswer(answer: $answer);
    }

    /** What deleting a deleted API resource permanently takes with it */
    public function previewPermanentDeletion(int $planetId, int $resourceId): DeletionPreview|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::GET,
            path: "/planets/{$planetId}/resources/permanent_deletion/{$resourceId}",
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : DeletionPreview::fromAnswer(answer: $answer);
    }

    /**
     * Restore a deleted API resource
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function restore(
        int $planetId,
        int $resourceId,
        ?string $idempotencyKey = null,
    ): ResourceRestoreAnswer|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/planets/{$planetId}/resources/{$resourceId}/restore",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : ResourceRestoreAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Rename a resource.
     *
     * @param string|null $resourceName Use letters, digits, underscores (_), or hyphens (-). Null leaves it as it is.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function update(
        int $planetId,
        int $resourceId,
        ?string $resourceName = null,
        ?string $idempotencyKey = null,
    ): ResourceName|CustomerAreaRefusal {
        $body = [];
        if ($resourceName !== null) {
            $body['resource_name'] = $resourceName;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/planets/{$planetId}/resources/{$resourceId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : ResourceName::fromAnswer(answer: $answer);
    }
}
