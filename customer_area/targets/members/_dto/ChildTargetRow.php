<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\members\_dto;

/**
 * One of `$childTargets` of `ZanAuthTargetMembers::assignRoles()` (`ChildTargetRowBody` in the API
 * document).
 */
final readonly class ChildTargetRow
{
    public function __construct(
        /** The id of the target type the target is chosen from. */
        public int $targetTypeId,
        /**
         * A target typed in a row of a list: a suggestion picked, which names the target with its URI, or the
         * target's display name or your app's id for it, in the target type chosen beside it.
         */
        public string $target,
    ) {}
}
