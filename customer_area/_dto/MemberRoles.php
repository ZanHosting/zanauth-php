<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthTeam::setRoles()` answers (`MemberRoles` in the API document). */
final readonly class MemberRoles
{
    /**
     * @internal
     *
     * @param list<int> $roleIds
     */
    public function __construct(
        /** The IDs of the roles the team member has after the change. */
        public array $roleIds,
        /** Whether this member is the only Admin. If so, they keep the Admin role until another member has it. */
        public bool $lastAdmin,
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
            lastAdmin: AnswerValues::requiredFlag(value: $answer['last_admin'] ?? null),
        );
    }
}
