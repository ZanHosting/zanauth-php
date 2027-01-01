<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\role_invites\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function get_object_vars;

/** What `ZanAuthRoleInvites::create()` answers (`RoleInviteAnswer` in the API document). */
final readonly class RoleInviteAnswer
{
    /** @internal */
    public function __construct(
        /**
         * Whether the roles were granted immediately because the user already has a role on this target or a
         * parent target. When true, no invite was created.
         */
        public bool $given,
        /** ID of the new role invite (can be used to cancel it). Null when the roles were granted immediately. */
        public ?int $roleInviteId,
        /** The username the roles were offered or granted to. */
        #[SensitiveParameter] public string $username,
        /**
         * Whether this username already belongs to a user. If true, the invite appears on the user's account
         * page (unless the roles were granted immediately); if false, the invite is attached to a sign-up
         * invitation.
         */
        public bool $userExists,
        /**
         * URL where the recipient can accept or decline the offer (their account page or the sign-up
         * invitation link). Returned for you to share directly when no email was sent; null if emailed or if
         * the roles were granted immediately.
         */
        #[SensitiveParameter] public ?string $link,
        /** Whether the invite was sent by email. */
        public bool $emailed,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            given: AnswerValues::requiredFlag(value: $answer['given'] ?? null),
            roleInviteId: AnswerValues::id(value: $answer['role_invite_id'] ?? null),
            username: AnswerValues::requiredText(value: $answer['username'] ?? null),
            userExists: AnswerValues::requiredFlag(value: $answer['user_exists'] ?? null),
            link: AnswerValues::text(value: $answer['link'] ?? null),
            emailed: AnswerValues::requiredFlag(value: $answer['emailed'] ?? null),
        );
    }

    /** Never the secrets it holds. */
    public function __debugInfo(): array
    {
        return ['link' => $this->link === null ? null : '(hidden)'] + get_object_vars($this);
    }
}
