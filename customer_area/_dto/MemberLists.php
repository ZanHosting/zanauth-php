<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function get_object_vars;

/** What `ZanAuthTeam::invite()` answers (`MemberLists` in the API document). */
final readonly class MemberLists
{
    /**
     * @internal
     *
     * @param list<FormChoice> $roleChoices
     * @param list<MemberLine> $members
     * @param list<RoleInviteLine> $roleInvites
     */
    public function __construct(
        /** The roles an invite can offer in this scope, each as an ID and a name. */
        public array $roleChoices,
        /** Everyone who has roles in this scope after the change, along with their roles. */
        public array $members,
        /** The role invites sent in this scope, newest first. */
        public array $roleInvites,
        /**
         * The link to share with the invited user, or null when the invite was sent by email. For a new user,
         * this is a sign-up link for the reserved username (returned only once); for an existing user, it is
         * their account page where they can accept the roles.
         */
        #[SensitiveParameter] public ?string $inviteLink = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            roleChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['role_choices'] ?? null)),
            ),
            members: array_map(
                MemberLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['members'] ?? null)),
            ),
            roleInvites: array_map(
                RoleInviteLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['role_invites'] ?? null)),
            ),
            inviteLink: AnswerValues::text(value: $answer['invite_link'] ?? null),
        );
    }

    /** Never the secrets it holds. */
    public function __debugInfo(): array
    {
        return ['inviteLink' => $this->inviteLink === null ? null : '(hidden)'] + get_object_vars($this);
    }
}
