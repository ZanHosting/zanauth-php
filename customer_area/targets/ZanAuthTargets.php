<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\SavedTarget;
use ZanHosting\ZanAuth\customer_area\_dto\TargetName;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanAuth\customer_area\targets\_dto\TargetBillingSummaryAnswer;
use ZanHosting\ZanAuth\customer_area\targets\_dto\TargetRecord;
use ZanHosting\ZanAuth\customer_area\targets\_dto\TargetRoleInvitesWithinAnswer;
use ZanHosting\ZanAuth\customer_area\targets\_dto\TargetSearchAnswer;
use ZanHosting\ZanAuth\customer_area\targets\_dto\TargetsOverview;
use ZanHosting\ZanAuth\customer_area\targets\_dto\TargetsWithinAnswer;
use ZanHosting\ZanAuth\customer_area\targets\_enum\TargetSortColumn;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_map;

/**
 * Every call of ZanAuth's API about one solar system's targets. For what an app usually needs, take
 * ZanAuthCustomerArea.
 */
final readonly class ZanAuthTargets extends SolarSystemCalls
{
    /**
     * Name a target
     *
     * @param string $targetUri The application URI that identifies this target.
     * @param string|null $displayName The name shown for the target; required when naming a target for the first time.
     * @param list<TargetName>|null $parents Parent targets that contain this target, nearest first.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function create(
        string $targetUri,
        ?string $displayName = null,
        ?array $parents = null,
        ?string $idempotencyKey = null,
    ): SavedTarget|CustomerAreaRefusal {
        $body = ['target_uri' => $targetUri];
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($parents !== null) {
            $body['parents'] = array_map(static fn(TargetName $entry): array => [
                'uri' => $entry->uri,
                'display_name' => $entry->displayName,
            ], $parents);
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/targets',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SavedTarget::fromAnswer(answer: $answer);
    }

    /**
     * Delete a target, all child targets beneath it, and all roles assigned or offered on them.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $targetId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/targets/{$targetId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /** Show a target, its child targets, the beings with roles assigned on it, and pending role invites. */
    public function get(int $targetId): TargetRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/targets/{$targetId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : TargetRecord::fromAnswer(answer: $answer);
    }

    /**
     * Show a target's billing summary
     *
     * @param string $uri URI of the root target to query. All descendant targets are included.
     */
    public function getBillingSummary(string $uri): TargetBillingSummaryAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::POST_JSON, path: '/targets/billing_summary', body: [
            'uri' => $uri,
        ]);
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : TargetBillingSummaryAnswer::fromAnswer(answer: $answer);
    }

    /** List the solar system's targets. */
    public function getOverview(): TargetsOverview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/targets');
        return $answer instanceof CustomerAreaRefusal ? $answer : TargetsOverview::fromAnswer(answer: $answer);
    }

    /**
     * Search the solar system's targets.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param TargetSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param string|null $uri Filter by all or part of the target URI.
     * @param string|null $displayName Filter by all or part of the display name.
     * @param string|null $nameOrId Targets whose display name or external id contains this text, ignoring case.
     * @param int|null $targetTypeId Only targets in this target type.
     * @param int|null $parentTargetId Only targets directly beneath this target.
     * @param int|null $withinTargetId Only targets beneath this target, at any depth.
     * @param string|null $exactUri Only the target with exactly this URI, such as organizations:6156. Returns no rows when there is none.
     */
    public function list(
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?TargetSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        ?string $uri = null,
        ?string $displayName = null,
        ?string $nameOrId = null,
        ?int $targetTypeId = null,
        ?int $parentTargetId = null,
        ?int $withinTargetId = null,
        ?string $exactUri = null,
    ): TargetSearchAnswer|CustomerAreaRefusal {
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
        if ($uri !== null) {
            $body['uri'] = $uri;
        }
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($nameOrId !== null) {
            $body['name_or_id'] = $nameOrId;
        }
        if ($targetTypeId !== null) {
            $body['target_type_id'] = (string)$targetTypeId;
        }
        if ($parentTargetId !== null) {
            $body['parent_target_id'] = (string)$parentTargetId;
        }
        if ($withinTargetId !== null) {
            $body['within_target_id'] = (string)$withinTargetId;
        }
        if ($exactUri !== null) {
            $body['exact_uri'] = $exactUri;
        }
        $answer = $this->send(requestType: CurlRequestType::POST_JSON, path: '/targets/search', body: $body);
        return $answer instanceof CustomerAreaRefusal ? $answer : TargetSearchAnswer::fromAnswer(answer: $answer);
    }

    /**
     * List role invites within a target
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param string $uri The URI of the target whose role invites are listed, together with the invites on every target beneath it.
     * @param int|null $roleInviteId Lists only this role invite, if it was sent for the target or a target beneath it and has not been accepted. Leave it empty to list every invite.
     * @param int|null $levelsBeneath How many levels beneath the target to include. 0 lists the invites for the target itself only, and 1 adds the targets directly beneath it. Leave it empty to include every level.
     */
    public function listRoleInvitesWithin(
        string $uri,
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?int $roleInviteId = null,
        ?int $levelsBeneath = null,
    ): TargetRoleInvitesWithinAnswer|CustomerAreaRefusal {
        $body = ['uri' => $uri];
        if ($page !== null) {
            $body['page'] = $page;
        }
        if ($resultsPerPage !== null) {
            $body['results_per_page'] = $resultsPerPage;
        }
        if ($roleInviteId !== null) {
            $body['role_invite_id'] = (string)$roleInviteId;
        }
        if ($levelsBeneath !== null) {
            $body['levels_beneath'] = $levelsBeneath;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/targets/within/role_invites',
            body: $body,
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : TargetRoleInvitesWithinAnswer::fromAnswer(answer: $answer);
    }

    /**
     * List roles held within a target
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param string $uri The URI of the target whose roles are listed, together with the roles on every target beneath it.
     * @param int|null $beingId Lists only the roles held by this user or machine. Leave it empty to list the roles of everyone.
     * @param int|null $levelsBeneath How many levels beneath the target to include. 0 lists the roles on the target itself only, and 1 adds the targets directly beneath it. Leave it empty to include every level.
     */
    public function listRolesWithin(
        string $uri,
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?int $beingId = null,
        ?int $levelsBeneath = null,
    ): TargetsWithinAnswer|CustomerAreaRefusal {
        $body = ['uri' => $uri];
        if ($page !== null) {
            $body['page'] = $page;
        }
        if ($resultsPerPage !== null) {
            $body['results_per_page'] = $resultsPerPage;
        }
        if ($beingId !== null) {
            $body['being_id'] = (string)$beingId;
        }
        if ($levelsBeneath !== null) {
            $body['levels_beneath'] = $levelsBeneath;
        }
        $answer = $this->send(requestType: CurlRequestType::POST_JSON, path: '/targets/within', body: $body);
        return $answer instanceof CustomerAreaRefusal ? $answer : TargetsWithinAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Update a target's display name.
     *
     * @param string|null $displayName The new display name (1 to 320 characters). For a galaxy, it is shown in the customer area. For a target, it is shown in emails and pages while the target's URI remains unchanged. Null leaves it as it is.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function update(
        int $targetId,
        ?string $displayName = null,
        ?string $idempotencyKey = null,
    ): SavedTarget|CustomerAreaRefusal {
        $body = [];
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/targets/{$targetId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SavedTarget::fromAnswer(answer: $answer);
    }
}
