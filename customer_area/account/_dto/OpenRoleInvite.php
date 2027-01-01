<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\RoleInviteStatus;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `AccountRecord::$roleInvites` (`OpenRoleInvite` in the API document). */
final readonly class OpenRoleInvite
{
    /**
     * @internal
     *
     * @param list<string> $roles
     */
    public function __construct(
        /** The role invite's ID, which you use to accept or decline it. */
        public int $roleInviteId,
        /** The display name of the solar system whose roles are offered. */
        public string $solarSystemName,
        /** The current names of the roles offered. */
        public array $roles,
        /** The invite's status: pending (0) until the user has been shown it, then seen (1). */
        public RoleInviteStatus|int $status,
        /**
         * The display name of the target the roles are offered on, or null if they are not offered on a
         * target.
         */
        public ?string $targetDisplayName = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            roleInviteId: AnswerValues::requiredId(value: $answer['role_invite_id'] ?? null),
            solarSystemName: AnswerValues::requiredText(value: $answer['solar_system_name'] ?? null),
            roles: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['roles'] ?? null)),
            status: AnswerValues::intCase(enum: RoleInviteStatus::class, value: $answer['status'] ?? null),
            targetDisplayName: AnswerValues::text(value: $answer['target_display_name'] ?? null),
        );
    }
}
