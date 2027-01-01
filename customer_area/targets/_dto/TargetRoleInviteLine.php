<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_enum\RoleInviteStatus;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `TargetRoleInvitesWithinAnswer::$roleInvites` (`TargetRoleInviteLine` in the API document). */
final readonly class TargetRoleInviteLine
{
    /**
     * @internal
     *
     * @param list<string> $roles
     */
    public function __construct(
        /** The role invite's ID. */
        public int $roleInviteId,
        /** The names of the roles the invite offers. */
        public array $roles,
        /** Current status of the invite: pending, seen, or declined. */
        public RoleInviteStatus|int $status,
        /** The URI of the target the roles are offered on. */
        public string $targetUri,
        /**
         * ID of the being the invite was sent to. Null if the invited person has not signed up yet, in which
         * case only the username is known.
         */
        public ?int $beingId = null,
        /** Username of the user invited to receive these roles. */
        #[SensitiveParameter] public ?string $username = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            roleInviteId: AnswerValues::requiredId(value: $answer['role_invite_id'] ?? null),
            roles: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['roles'] ?? null)),
            status: AnswerValues::intCase(enum: RoleInviteStatus::class, value: $answer['status'] ?? null),
            targetUri: AnswerValues::requiredText(value: $answer['target_uri'] ?? null),
            beingId: AnswerValues::id(value: $answer['being_id'] ?? null),
            username: AnswerValues::text(value: $answer['username'] ?? null),
        );
    }
}
