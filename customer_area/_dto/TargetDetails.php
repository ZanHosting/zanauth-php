<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\UsernameEmailRule;

/** A target as ZanAuth's customer area shows it: its id, the beings holding roles on it, the role invites offered on it not accepted, and which usernames an offer takes. */
final readonly class TargetDetails
{
    /**
     * @param list<TargetHolder> $holders
     * @param list<TargetRoleInvite> $roleInvites
     */
    public function __construct(
        public int $targetId,
        public array $holders,
        public array $roleInvites,
        /** Which usernames an offer of roles here takes, by the solar system's rule. */ public UsernameEmailRule|int $usernameEmailRule,
    ) {}
}
