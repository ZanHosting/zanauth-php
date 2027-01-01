<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\target_roles\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/**
 * What `ZanAuthBeingTargetRoles::remove()` answers (`BeingTargetRolesRemovalAnswer` in the API
 * document).
 */
final readonly class BeingTargetRolesRemovalAnswer
{
    /** @internal */
    public function __construct(
        /** Number of roles removed by this request. */
        public int $rolesRemoved,
        /**
         * Number of role invites taken back by this request. An invite that was already accepted is not
         * counted, because its roles are removed with the other roles.
         */
        public int $roleInvitesTakenBack,
        /** True if the request stopped before it finished. Send the same request again until this is false. */
        public bool $moreToRemove,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            rolesRemoved: AnswerValues::requiredNumber(value: $answer['roles_removed'] ?? null),
            roleInvitesTakenBack: AnswerValues::requiredNumber(value: $answer['role_invites_taken_back'] ?? null),
            moreToRemove: AnswerValues::requiredFlag(value: $answer['more_to_remove'] ?? null),
        );
    }
}
