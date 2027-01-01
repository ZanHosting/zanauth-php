<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/** One target, as a page of a target type's targets lists it. */
final readonly class TargetLine
{
    public function __construct(
        public int $targetId,
        public string $uri,
        public string $displayName,
        public int $targetTypeId,
        public ?int $parentTargetId,
    ) {}
}
