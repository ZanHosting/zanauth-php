<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\members\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthTargetMembers::setRoles()` answers (`TargetMemberRolesAnswer` in the API document). */
final readonly class TargetMemberRolesAnswer
{
    /**
     * @internal
     *
     * @param list<int> $roleIds
     */
    public function __construct(
        /** IDs of the target-scoped roles now assigned to the member on this target. */
        public array $roleIds,
        /** Whether this member is now the sole holder of the protected role on this target. */
        public bool $lastKeptHolder,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            roleIds: AnswerValues::ids(value: AnswerValues::requiredArray(value: $answer['role_ids'] ?? null)),
            lastKeptHolder: AnswerValues::requiredFlag(value: $answer['last_kept_holder'] ?? null),
        );
    }
}
