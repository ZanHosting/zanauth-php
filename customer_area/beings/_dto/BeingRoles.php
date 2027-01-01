<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthBeings::setRoles()` answers (`BeingRoles` in the API document). */
final readonly class BeingRoles
{
    /**
     * @internal
     *
     * @param list<int> $plainRoleIds
     */
    public function __construct(
        /**
         * IDs of the user's current non-targeted roles. Includes the solar system's default role unless the
         * user is excluded from it.
         */
        public array $plainRoleIds,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            plainRoleIds: AnswerValues::ids(value: AnswerValues::requiredArray(
                value: $answer['plain_role_ids'] ?? null,
            )),
        );
    }
}
