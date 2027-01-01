<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/**
 * A target as naming or renaming it answers: its id, its URI, and its
 * display name as it now stands.
 */
final readonly class NamedTargetSummary
{
    public function __construct(
        public int $targetId,
        public string $uri,
        public string $displayName,
    ) {}
}
