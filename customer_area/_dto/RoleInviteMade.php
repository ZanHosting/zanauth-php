<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use SensitiveParameter;

/**
 * What offering roles did: the roles given at once to someone who already
 * holds a role on the target or on one it is within (`given`, no invite
 * made); otherwise the role invite ZanAuth made, whether an account
 * already went by the username, which accepts it on its account page, or
 * someone was invited to sign up with it waiting, its link to hand over,
 * null once emailed, and whether the email went.
 */
final readonly class RoleInviteMade
{
    public function __construct(
        public bool $given,
        public ?int $roleInviteId,
        public bool $accountExists,
        #[SensitiveParameter] public ?string $link,
        public bool $emailed,
    ) {}

    /** Never the invite link, which accepts the invite. */
    public function __debugInfo(): array
    {
        return [
            'given' => $this->given,
            'roleInviteId' => $this->roleInviteId,
            'accountExists' => $this->accountExists,
            'emailed' => $this->emailed,
        ];
    }
}
