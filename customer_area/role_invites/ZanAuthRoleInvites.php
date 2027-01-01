<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\role_invites;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\TargetName;
use ZanHosting\ZanAuth\customer_area\_enum\Language;
use ZanHosting\ZanAuth\customer_area\role_invites\_dto\RoleInviteAnswer;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_map;

/**
 * Every call of ZanAuth's API about one solar system's role invites. For what an app usually needs,
 * take ZanAuthCustomerArea.
 */
final readonly class ZanAuthRoleInvites extends SolarSystemCalls
{
    /**
     * Offer roles on a target to a username. Users who already have a role on the target or an ancestor
     * target receive them immediately; other existing users can accept them on their account page, and
     * anyone else is invited to sign up.
     *
     * @param string $username Username to offer the roles to. If an existing user already has a role on this target or a parent target, the roles are granted immediately. Otherwise, existing users accept the invite on their account page, and new users are invited to sign up. Machines are rejected here; assign roles to machines directly.
     * @param string $targetUri URI of the target these roles apply to.
     * @param string|null $displayName Display name for the target. Required when creating a new target URI.
     * @param list<TargetName>|null $parents Parent targets containing this target, ordered from nearest to farthest (immediate parent first, up to the top-level target). Any new parent targets are created automatically. Each target records its immediate parent and keeps the first parent assigned to it.
     * @param list<int> $roleIds IDs of the roles to offer. Every role must require a target.
     * @param string|null $email Email address to send the invite to, when it is sent by email. Where usernames must be email addresses, it can be left out and the username is used. This address is not stored.
     * @param bool|null $sendEmail Email the invite to the provided address instead of returning the invite link for you to share.
     * @param Language|null $emailLanguage The language of the invite email for someone who isn't a user yet, as a number from the Language enum. It must be a language your sign-in pages offer. An existing user gets the email in their saved language. If omitted, the email uses the request's language.
     * @param int|null $planetId Planet whose sign-in start page new users are sent to when signing up. If omitted, invitations lead to the account page instead.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function create(
        #[SensitiveParameter] string $username,
        string $targetUri,
        array $roleIds,
        ?string $displayName = null,
        ?array $parents = null,
        #[SensitiveParameter] ?string $email = null,
        ?bool $sendEmail = null,
        ?Language $emailLanguage = null,
        ?int $planetId = null,
        ?string $idempotencyKey = null,
    ): RoleInviteAnswer|CustomerAreaRefusal {
        $body = ['username' => $username, 'target_uri' => $targetUri, 'role_ids' => array_map('strval', $roleIds)];
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($parents !== null) {
            $body['parents'] = array_map(static fn(TargetName $entry): array => [
                'uri' => $entry->uri,
                'display_name' => $entry->displayName,
            ], $parents);
        }
        if ($email !== null) {
            $body['email'] = $email;
        }
        if ($sendEmail !== null) {
            $body['send_email'] = $sendEmail;
        }
        if ($emailLanguage !== null) {
            $body['email_language'] = $emailLanguage->value;
        }
        if ($planetId !== null) {
            $body['planet_id'] = (string)$planetId;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/role_invites',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : RoleInviteAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Revoke an unaccepted role invite.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $roleInviteId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/role_invites/{$roleInviteId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }
}
