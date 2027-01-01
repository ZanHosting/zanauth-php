<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/**
 * A role invite offered on a target and not accepted, as ZanAuth's
 * customer area shows it: its id, who it is for, the roles offered, and
 * what became of it so far (ZanAuth's RoleInviteStatus: 0 waiting, 1
 * seen, 3 declined), and the URI of the target it is on.
 */
final readonly class TargetRoleInvite
{
    /**
     * @param list<string> $roles
     * @param int|null $beingId The being it is for, when that being has an
     *     account; null while the person invited has not signed up yet,
     *     and from a ZanAuth that does not answer it.
     */
    public function __construct(
        public int $roleInviteId,
        public ?string $username,
        public array $roles,
        public int $status,
        public string $targetUri,
        public ?int $beingId = null,
    ) {}
}
