<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\UsernameEmailRule;

/**
 * One page of the roles held on a target and everything beneath it, as
 * ZanAuth's customer area shows them: the target's id, one line per role
 * held, each saying which being holds it and on which target, and the
 * page after this one.
 */
final readonly class TargetsWithin
{
    /**
     * @param list<TargetHolder> $holders One line per role held, each with its one role's name.
     * @param ?int $nextPage The page after this one; null on the last.
     */
    public function __construct(
        public int $targetId,
        public array $holders,
        /** Which usernames an offer of roles here takes, by the solar system's rule. */ public UsernameEmailRule|int $usernameEmailRule,
        public ?int $nextPage,
        /** How many lines there are on every page; 0 from a ZanAuth node that did not say. */
        public int $totalResults = 0,
    ) {}

    /**
     * The page's lines as one per being and target, in the order each
     * first appears, with the roles of its lines: what a list of people
     * shows. A being and target whose roles go on past this page are
     * listed again on the next.
     *
     * @return list<TargetHolder>
     */
    public function holdersByBeingAndTarget(): array
    {
        $roles = [];
        $first = [];
        foreach ($this->holders as $holder) {
            $key = "{$holder->beingId}:{$holder->targetUri}";
            $first[$key] ??= $holder;
            foreach ($holder->roles as $role) {
                $roles[$key][] = $role;
            }
        }
        $merged = [];
        foreach ($first as $key => $holder) {
            $merged[] = new TargetHolder(
                beingId: $holder->beingId,
                username: $holder->username,
                machine: $holder->machine,
                roles: $roles[$key] ?? [],
                targetUri: $holder->targetUri,
                targetDisplayName: $holder->targetDisplayName,
                rolesHeldWithin: $holder->rolesHeldWithin,
            );
        }
        return $merged;
    }
}
