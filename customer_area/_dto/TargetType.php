<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/**
 * One target type of the solar system, as ZanAuth answers it: its
 * id, code, display name, the target type it sits beneath, and the start
 * of every URI of its targets.
 */
final readonly class TargetType
{
    public function __construct(
        public int $targetTypeId,
        public string $code,
        public string $displayName,
        public ?int $parentTargetTypeId,
        public string $uriPrefix,
    ) {}
}
