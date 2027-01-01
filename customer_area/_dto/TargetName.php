<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/**
 * A target as an app names it to ZanAuth: its URI, and the display name
 * it is shown by when ZanAuth writes it.
 */
final readonly class TargetName
{
    public function __construct(
        public string $uri,
        public string $displayName,
    ) {}
}
