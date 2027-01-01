<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/**
 * One being, as the search of a solar system's beings lists it: its id,
 * its username (null when it has none), its status as ZanAuth words it
 * for a page, and whether it is a machine, which is null while the search
 * does not answer a being's kind.
 */
final readonly class BeingEntry
{
    public function __construct(
        public int $beingId,
        public ?string $username,
        public string $statusLabel,
        public ?bool $machine,
    ) {}
}
