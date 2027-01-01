<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\invites;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_enum\Language;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\beings\_dto\InviteTargetRow;
use ZanHosting\ZanAuth\customer_area\beings\invites\_dto\InvitesAnswer;
use ZanHosting\ZanAuth\customer_area\beings\invites\_dto\InviteSearchAnswer;
use ZanHosting\ZanAuth\customer_area\beings\invites\_enum\InviteSortColumn;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_filter;
use function array_map;

/**
 * Every call of ZanAuth's API about the invites of one solar system's beings. For what an app usually
 * needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthBeingInvites extends SolarSystemCalls
{
    /**
     * Invite someone to sign up with optional solar-system or target roles. If the username already
     * belongs to a user, the roles are offered to that user instead.
     *
     * @param string $username Username reserved for the invited user until they sign up. If a user already has this username, the roles are offered to them instead.
     * @param string|null $email Email address to send the invite to, when it is sent by email. Where usernames must be email addresses, it can be left out and the username is used. This address is not stored.
     * @param bool|null $sendEmail Send the invite by email, instead of returning a link to share manually. It goes to the address given, or, where usernames must be email addresses, to the username.
     * @param Language|null $emailLanguage The language of the invite email for someone who isn't a user yet, as a number from the Language enum. It must be a language your sign-in pages offer. An existing user gets the email in their saved language. If omitted, the email uses the request's language.
     * @param int $planetId The planet whose sign-in page the invited user will use to sign up.
     * @param list<int>|null $roleIds The IDs of the roles to offer that do not require a target.
     * @param list<InviteTargetRow>|null $targets Roles on targets the invite offers: in each row, a target type, a target in it by its display name or id, and the roles there. Only stored targets can be chosen.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function create(
        #[SensitiveParameter] string $username,
        int $planetId,
        #[SensitiveParameter] ?string $email = null,
        ?bool $sendEmail = null,
        ?Language $emailLanguage = null,
        ?array $roleIds = null,
        ?array $targets = null,
        ?string $idempotencyKey = null,
    ): InvitesAnswer|CustomerAreaRefusal {
        $body = ['username' => $username, 'planet_id' => (string)$planetId];
        if ($email !== null) {
            $body['email'] = $email;
        }
        if ($sendEmail !== null) {
            $body['send_email'] = $sendEmail;
        }
        if ($emailLanguage !== null) {
            $body['email_language'] = $emailLanguage->value;
        }
        if ($roleIds !== null) {
            $body['role_ids'] = array_map('strval', $roleIds);
        }
        if ($targets !== null) {
            $body['targets'] = array_map(static fn(InviteTargetRow $entry): array => array_filter(
                [
                    'target_type_id' => (string)$entry->targetTypeId,
                    'target' => $entry->target,
                    'role_ids' => $entry->roleIds === null ? null : array_map('strval', $entry->roleIds),
                ],
                static fn(mixed $value): bool => $value !== null,
            ), $targets);
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/beings/invites',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : InvitesAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Revoke a pending invite.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $inviteId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/beings/invites/{$inviteId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Search the solar system's invites.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param InviteSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     */
    public function list(
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?InviteSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
    ): InviteSearchAnswer|CustomerAreaRefusal {
        $body = [];
        if ($page !== null) {
            $body['page'] = $page;
        }
        if ($resultsPerPage !== null) {
            $body['results_per_page'] = $resultsPerPage;
        }
        if ($sortColumn !== null) {
            $body['sort_column'] = $sortColumn->value;
        }
        if ($sortDirection !== null) {
            $body['sort_direction'] = $sortDirection->value;
        }
        $answer = $this->send(requestType: CurlRequestType::POST_JSON, path: '/beings/invites/search', body: $body);
        return $answer instanceof CustomerAreaRefusal ? $answer : InviteSearchAnswer::fromAnswer(answer: $answer);
    }
}
