<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\team;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\MemberLists;
use ZanHosting\ZanAuth\customer_area\_dto\MemberRecord;
use ZanHosting\ZanAuth\customer_area\_dto\MemberRoles;
use ZanHosting\ZanAuth\customer_area\_enum\Language;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanAuth\customer_area\team\_dto\MembersPage;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_map;

/**
 * Every call of ZanAuth's API about one solar system's team. For what an app usually needs, take
 * ZanAuthCustomerArea.
 */
final readonly class ZanAuthTeam extends SolarSystemCalls
{
    /**
     * Revoke an unaccepted role invite.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function deleteRoleInvite(int $roleInviteId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/team/role_invites/{$roleInviteId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /** Show a solar system team member and their assigned roles. */
    public function get(int $beingId): MemberRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/team/{$beingId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : MemberRecord::fromAnswer(answer: $answer);
    }

    /**
     * Invite people to the solar system by email, with roles.
     *
     * @param list<int> $roleIds The IDs of the roles to offer the invited user, chosen from roleChoices. Provide at least one.
     * @param string $username The username they will get, reserved for them until they sign up.
     * @param string|null $email Email address to send the invite to, when it is sent by email. Where usernames must be email addresses, it can be left out and the username is used. This address is not stored.
     * @param bool|null $sendEmail Email the invite to the address above. If turned off, you'll receive an invite link to share yourself.
     * @param Language|null $emailLanguage The language of the invite email for someone who isn't a user yet, as a number from the Language enum. It must be a language your sign-in pages offer. An existing user gets the email in their saved language. If omitted, the email uses the request's language.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function invite(
        array $roleIds,
        #[SensitiveParameter] string $username,
        #[SensitiveParameter] ?string $email = null,
        ?bool $sendEmail = null,
        ?Language $emailLanguage = null,
        ?string $idempotencyKey = null,
    ): MemberLists|CustomerAreaRefusal {
        $body = ['role_ids' => array_map('strval', $roleIds), 'username' => $username];
        if ($email !== null) {
            $body['email'] = $email;
        }
        if ($sendEmail !== null) {
            $body['send_email'] = $sendEmail;
        }
        if ($emailLanguage !== null) {
            $body['email_language'] = $emailLanguage->value;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/team',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : MemberLists::fromAnswer(answer: $answer);
    }

    /** List the solar system's team members and pending role invites. */
    public function list(): MembersPage|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/team');
        return $answer instanceof CustomerAreaRefusal ? $answer : MembersPage::fromAnswer(answer: $answer);
    }

    /**
     * Set a team member's solar system roles, or remove all roles to remove them from the team.
     *
     * @param list<int> $roleIds The full list of role IDs to assign to this member. Sending an empty list removes them from the team.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function setRoles(
        int $beingId,
        array $roleIds,
        ?string $idempotencyKey = null,
    ): MemberRoles|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: "/team/{$beingId}",
            body: ['role_ids' => array_map('strval', $roleIds)],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : MemberRoles::fromAnswer(answer: $answer);
    }
}
