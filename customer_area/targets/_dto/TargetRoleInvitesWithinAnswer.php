<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\Pagination;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/**
 * What `ZanAuthTargets::listRoleInvitesWithin()` answers (`TargetRoleInvitesWithinAnswer` in the API
 * document).
 */
final readonly class TargetRoleInvitesWithinAnswer
{
    /**
     * @internal
     *
     * @param list<TargetRoleInviteLine> $roleInvites
     */
    public function __construct(
        /** Pagination details for this page of results. */
        public Pagination $pagination,
        /** The ID of the target named by the URI. */
        public int $targetId,
        /**
         * The role invites on this page that have not been accepted, in the order they were sent. Each one
         * names the URI of the target it was sent for.
         */
        public array $roleInvites,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            pagination: Pagination::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['pagination'] ?? null,
            )),
            targetId: AnswerValues::requiredId(value: $answer['target_id'] ?? null),
            roleInvites: array_map(
                TargetRoleInviteLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['role_invites'] ?? null)),
            ),
        );
    }
}
