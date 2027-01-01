<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\role_invites\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthAccountRoleInvites::accept()` answers (`AccountRoleInvite` in the API document). */
final readonly class AccountRoleInvite
{
    /** @internal */
    public function __construct(
        /** The ID of the role invite that was just accepted or declined. */
        public int $roleInviteId,
        /**
         * Always false. Once an invite is accepted or declined, it is no longer pending and is hidden from the
         * page.
         */
        public bool $open,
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
            open: AnswerValues::requiredFlag(value: $answer['open'] ?? null),
        );
    }
}
