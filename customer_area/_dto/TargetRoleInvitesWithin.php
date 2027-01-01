<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/**
 * One page of the role invites not accepted on a target and everything
 * beneath it, as ZanAuth's customer area shows them: the target's id,
 * the invites, each saying which target it is on, and the page after
 * this one.
 */
final readonly class TargetRoleInvitesWithin
{
    /**
     * @param list<TargetRoleInvite> $roleInvites
     * @param ?int $nextPage The page after this one; null on the last.
     */
    public function __construct(
        public int $targetId,
        public array $roleInvites,
        public ?int $nextPage,
    ) {}
}
