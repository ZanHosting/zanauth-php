<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\members;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanAuth\customer_area\targets\members\_dto\ChildTargetRow;
use ZanHosting\ZanAuth\customer_area\targets\members\_dto\TargetMemberRolesAnswer;
use ZanHosting\ZanAuth\customer_area\targets\members\_enum\RoleReach;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_map;

/**
 * Every call of ZanAuth's API about the members of one solar system's targets. For what an app usually
 * needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthTargetMembers extends SolarSystemCalls
{
    /**
     * Assign target member roles
     *
     * @param string $username The username of the user or machine to assign the roles to. They must already exist in this solar system or have an open invite. To invite someone new, create a role invite instead.
     * @param list<int> $roleIds Target-scoped role IDs to assign.
     * @param RoleReach|null $reach Where the roles are given: on this target, which also covers every target beneath it now and later, or only on the targets chosen beneath it.
     * @param list<ChildTargetRow>|null $childTargets The targets beneath this one to give the roles on, when the roles go only on chosen targets. Each is a target type beneath this target's target type and a target in it, typed by its display name or id.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function assignRoles(
        int $targetId,
        #[SensitiveParameter] string $username,
        array $roleIds,
        ?RoleReach $reach = null,
        ?array $childTargets = null,
        ?string $idempotencyKey = null,
    ): ?CustomerAreaRefusal {
        $body = ['username' => $username, 'role_ids' => array_map('strval', $roleIds)];
        if ($reach !== null) {
            $body['reach'] = $reach->value;
        }
        if ($childTargets !== null) {
            $body['child_targets'] = array_map(static fn(ChildTargetRow $entry): array => [
                'target_type_id' => (string)$entry->targetTypeId,
                'target' => $entry->target,
            ], $childTargets);
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/targets/{$targetId}/members",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Set a target member's roles
     *
     * @param list<int> $roleIds The target-scoped roles to assign to the member on this target. Leave empty to remove the member from the target.
     * @param int|null $mustKeepRoleId Optional role that cannot be removed from its last remaining member on this target.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function setRoles(
        int $targetId,
        int $beingId,
        array $roleIds,
        ?int $mustKeepRoleId = null,
        ?string $idempotencyKey = null,
    ): TargetMemberRolesAnswer|CustomerAreaRefusal {
        $body = ['role_ids' => array_map('strval', $roleIds)];
        if ($mustKeepRoleId !== null) {
            $body['must_keep_role_id'] = (string)$mustKeepRoleId;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: "/targets/{$targetId}/members/{$beingId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : TargetMemberRolesAnswer::fromAnswer(answer: $answer);
    }
}
