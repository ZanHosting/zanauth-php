<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\targets;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\TargetName;
use ZanHosting\ZanAuth\customer_area\beings\targets\_dto\BeingTargets;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_map;

/**
 * Every call of ZanAuth's API about the targets of one solar system's beings. For what an app usually
 * needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthBeingTargets extends SolarSystemCalls
{
    /**
     * Assign roles to a being on a target identified by URI.
     *
     * @param string|null $targetUri The target's URI, as your app names it, such as organizations:6156. A new target is written with its display name and parents. Leave it out to choose a stored target by its target type and id instead.
     * @param string|null $displayName Human-readable name for the target. Required for new targets; leave empty to keep an existing target's current name.
     * @param list<int>|null $roleIds IDs of the target-scoped roles to assign on this target. At least one role ID is required.
     * @param int|null $targetTypeId The id of the target type the target is chosen from.
     * @param int|null $targetId The id of the target chosen in that target type.
     * @param int|null $childTargetTypeId Optional. The id of a target type directly beneath the first, to choose a target beneath the first target.
     * @param int|null $childTargetId Optional. The id of the target chosen in the child target type, directly beneath the first target.
     * @param list<TargetName>|null $parents Parent targets containing this target, ordered from immediate parent up to the top-level ancestor. New targets are created automatically. Each target records its immediate parent the first time one is specified and retains it thereafter.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function assignRoles(
        int $beingId,
        ?string $targetUri = null,
        ?string $displayName = null,
        ?array $roleIds = null,
        ?int $targetTypeId = null,
        ?int $targetId = null,
        ?int $childTargetTypeId = null,
        ?int $childTargetId = null,
        ?array $parents = null,
        ?string $idempotencyKey = null,
    ): BeingTargets|CustomerAreaRefusal {
        $body = [];
        if ($targetUri !== null) {
            $body['target_uri'] = $targetUri;
        }
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($roleIds !== null) {
            $body['role_ids'] = array_map('strval', $roleIds);
        }
        if ($targetTypeId !== null) {
            $body['target_type_id'] = (string)$targetTypeId;
        }
        if ($targetId !== null) {
            $body['target_id'] = (string)$targetId;
        }
        if ($childTargetTypeId !== null) {
            $body['child_target_type_id'] = (string)$childTargetTypeId;
        }
        if ($childTargetId !== null) {
            $body['child_target_id'] = (string)$childTargetId;
        }
        if ($parents !== null) {
            $body['parents'] = array_map(static fn(TargetName $entry): array => [
                'uri' => $entry->uri,
                'display_name' => $entry->displayName,
            ], $parents);
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/targets",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : BeingTargets::fromAnswer(answer: $answer);
    }

    /**
     * Remove a role from a being on a target.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function removeRole(
        int $beingId,
        int $targetId,
        int $roleId,
        ?string $idempotencyKey = null,
    ): BeingTargets|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/beings/{$beingId}/targets/{$targetId}/roles/{$roleId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : BeingTargets::fromAnswer(answer: $answer);
    }
}
