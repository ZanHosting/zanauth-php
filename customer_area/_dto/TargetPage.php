<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/** One page of targets, and how many pages there are. */
final readonly class TargetPage
{
    /** @param list<TargetLine> $targets */
    public function __construct(
        public array $targets,
        public int $page,
        public int $pages,
        public int $total,
    ) {}
}
