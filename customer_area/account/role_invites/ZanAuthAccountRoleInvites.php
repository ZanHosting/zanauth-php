<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\role_invites;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\account\role_invites\_dto\AccountRoleInvite;
use ZanHosting\ZanAuth\customer_area\AccountCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/** Every call of ZanAuth's API about the role invites of the program's own account. */
final readonly class ZanAuthAccountRoleInvites extends AccountCalls
{
    /**
     * Accept the roles offered by a role invite.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function accept(int $roleInviteId, ?string $idempotencyKey = null): AccountRoleInvite|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/role_invites/{$roleInviteId}/accept",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : AccountRoleInvite::fromAnswer(answer: $answer);
    }

    /**
     * Decline the roles offered by a role invite.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function decline(int $roleInviteId, ?string $idempotencyKey = null): AccountRoleInvite|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/role_invites/{$roleInviteId}/decline",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : AccountRoleInvite::fromAnswer(answer: $answer);
    }
}
