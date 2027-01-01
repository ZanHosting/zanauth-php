<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\invites\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function get_object_vars;

/** What `ZanAuthBeingInvites::create()` answers (`InvitesAnswer` in the API document). */
final readonly class InvitesAnswer
{
    /** @internal */
    public function __construct(
        /**
         * Whether the username already belonged to an existing user, so the roles were offered to that user
         * (or granted directly where they already have a role) instead of creating a sign-up invite.
         */
        public bool $offeredToExistingUser,
        /**
         * The link for the newly created invite to share with the recipient. Whoever opens it signs up with
         * the reserved username. Shown only once.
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
            offeredToExistingUser: AnswerValues::requiredFlag(value: $answer['offered_to_existing_user'] ?? null),
            inviteLink: AnswerValues::text(value: $answer['invite_link'] ?? null),
        );
    }

    /** Never the secrets it holds. */
    public function __debugInfo(): array
    {
        return ['inviteLink' => $this->inviteLink === null ? null : '(hidden)'] + get_object_vars($this);
    }
}
