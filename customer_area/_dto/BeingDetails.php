<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/**
 * One being as ZanAuth's customer area shows it: what it is, its roles on
 * targets, and how long the tokens its credentials get last.
 */
final readonly class BeingDetails
{
    /**
     * @param list<TargetRoles> $targets
     * @param list<int> $plainRoleIds The roles it holds on no target, which reach every target.
     * @param int|null $tokenLifetime Minutes the tokens its programs get with its credentials last; null follows the solar system's token lifetime.
     */
    public function __construct(
        public int $beingId,
        public bool $machine,
        public array $targets,
        public array $plainRoleIds,
        public ?int $tokenLifetime,
        public ?string $username = null,
    ) {}

    /**
     * Whether it holds a role on this target and none anywhere else: no
     * role on another target, and none on no target, which would reach
     * every target. So it is for a machine made there that no one has
     * given a role anywhere else.
     */
    public function holdsRolesOnlyOn(string $targetUri): bool
    {
        if ($this->plainRoleIds !== []) {
            return false;
        }
        $holdsHere = false;
        foreach ($this->targets as $target) {
            if ($target->roles === []) {
                continue;
            }
            if ($target->uri !== $targetUri) {
                return false;
            }
            $holdsHere = true;
        }
        return $holdsHere;
    }

    /** Whether it holds no role at all: none on a target and none on no target. */
    public function holdsNoRole(): bool
    {
        if ($this->plainRoleIds !== []) {
            return false;
        }
        foreach ($this->targets as $target) {
            if ($target->roles !== []) {
                return false;
            }
        }
        return true;
    }
}
