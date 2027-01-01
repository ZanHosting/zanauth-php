<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/** A being holding roles on a target: a person or a machine, and which, and the target's URI and, from a list within a tree, its name and the being's count there. */
final readonly class TargetHolder
{
    /** @param list<string> $roles The names of the roles held there. */
    public function __construct(
        public int $beingId,
        public ?string $username,
        public bool $machine,
        public array $roles,
        public string $targetUri,
        /** The target's display name; null when the list did not carry it (another call, or a ZanAuth node from before). */
        public ?string $targetDisplayName = null,
        /** How many roles the being holds within the tree the list was asked of; null when the list did not carry it. */
        public ?int $rolesHeldWithin = null,
    ) {}
}
