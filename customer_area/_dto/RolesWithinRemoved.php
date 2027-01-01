<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/**
 * What one call removing a being's roles within a target did: how many
 * roles went, how many role invites not yet accepted were taken back,
 * and whether some may be left, in which case the caller sends the same
 * call again.
 */
final readonly class RolesWithinRemoved
{
    public function __construct(
        public int $rolesRemoved,
        public int $roleInvitesTakenBack,
        public bool $moreToRemove,
    ) {}
}
