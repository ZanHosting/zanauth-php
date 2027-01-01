<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_enum\RoleInviteStatus;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `TargetRecord::$roleInvites` (`RoleInviteLine` in the API document). */
final readonly class RoleInviteLine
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
        /** Current status of the invite: pending, seen, accepted, declined. */
        public RoleInviteStatus|int $status,
        /** Display label for the invite status: Pending, Seen, Accepted, or Declined. */
        public string $statusLabel,
        /** The username of the user who is offered the roles. */
        #[SensitiveParameter] public ?string $username = null,
        /** The address to revoke this invite with a DELETE request. Not set once the invite is accepted. */
        public ?string $takeBackUrl = null,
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
            statusLabel: AnswerValues::requiredText(value: $answer['status_label'] ?? null),
            username: AnswerValues::text(value: $answer['username'] ?? null),
            takeBackUrl: AnswerValues::text(value: $answer['take_back_url'] ?? null),
        );
    }
}
