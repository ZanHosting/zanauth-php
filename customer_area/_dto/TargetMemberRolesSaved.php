<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/**
 * The target-scoped roles a being now holds on one target, and whether it
 * is the sole holder of the kept role there.
 */
final readonly class TargetMemberRolesSaved
{
    /** @param list<int> $roleIds */
    public function __construct(
        public array $roleIds,
        public bool $lastKeptHolder,
    ) {}
}
