<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/** The roles a being holds on one target. */
final readonly class TargetRoles
{
    /** @param array<int, string> $roles Role id => role name. */
    public function __construct(
        public int $targetId,
        public string $uri,
        public string $displayName,
        public array $roles,
    ) {}
}
