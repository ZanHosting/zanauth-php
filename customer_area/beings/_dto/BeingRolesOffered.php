<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function get_object_vars;

/** What `ZanAuthBeings::createRoleInvite()` answers (`BeingRolesOffered` in the API document). */
final readonly class BeingRolesOffered
{
    /**
     * @internal
     *
     * @param list<BeingTargetLine> $targets
     */
    public function __construct(
        /** Targets on which the user has roles, along with those roles, after the change. */
        public array $targets,
        /**
         * Whether the roles were granted immediately because the user already has a role on the target or an
         * ancestor target.
         */
        public bool $given,
        /**
         * ID of the created role invite pending on the user's account page, or null if the roles were granted
         * immediately.
         */
        public ?int $roleInviteId,
        /** Sign-up invite link to share with a user who has not signed up yet, or null otherwise. */
        #[SensitiveParameter] public ?string $inviteLink,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            targets: array_map(
                BeingTargetLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['targets'] ?? null)),
            ),
            given: AnswerValues::requiredFlag(value: $answer['given'] ?? null),
            roleInviteId: AnswerValues::id(value: $answer['role_invite_id'] ?? null),
            inviteLink: AnswerValues::text(value: $answer['invite_link'] ?? null),
        );
    }

    /** Never the secrets it holds. */
    public function __debugInfo(): array
    {
        return ['inviteLink' => $this->inviteLink === null ? null : '(hidden)'] + get_object_vars($this);
    }
}
