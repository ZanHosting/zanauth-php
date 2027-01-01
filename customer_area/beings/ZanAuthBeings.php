<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings;

use SensitiveParameter;
use ZanHosting\ZanAuth\_enum\FieldValue;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\DeletionPreview;
use ZanHosting\ZanAuth\customer_area\_dto\TargetName;
use ZanHosting\ZanAuth\customer_area\_enum\BeingKind;
use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\_enum\SignInMethod;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\beings\_dto\BeingCreated;
use ZanHosting\ZanAuth\customer_area\beings\_dto\BeingLegalAcceptances;
use ZanHosting\ZanAuth\customer_area\beings\_dto\BeingLinkedAccounts;
use ZanHosting\ZanAuth\customer_area\beings\_dto\BeingMethods;
use ZanHosting\ZanAuth\customer_area\beings\_dto\BeingRecord;
use ZanHosting\ZanAuth\customer_area\beings\_dto\BeingRestoreAnswer;
use ZanHosting\ZanAuth\customer_area\beings\_dto\BeingRoles;
use ZanHosting\ZanAuth\customer_area\beings\_dto\BeingRolesOffered;
use ZanHosting\ZanAuth\customer_area\beings\_dto\BeingSearchAnswer;
use ZanHosting\ZanAuth\customer_area\beings\_dto\BeingSignIns;
use ZanHosting\ZanAuth\customer_area\beings\_dto\BeingsOverview;
use ZanHosting\ZanAuth\customer_area\beings\_dto\InviteTargetRow;
use ZanHosting\ZanAuth\customer_area\beings\_dto\RecoveryLinkAnswer;
use ZanHosting\ZanAuth\customer_area\beings\_dto\SavedBeing;
use ZanHosting\ZanAuth\customer_area\beings\_enum\BeingSortColumn;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_filter;
use function array_map;

/**
 * Every call of ZanAuth's API about one solar system's beings. For what an app usually needs, take
 * ZanAuthCustomerArea.
 */
final readonly class ZanAuthBeings extends SolarSystemCalls
{
    /**
     * Create a being: a person, an AI or a machine.
     *
     * @param BeingKind $kind Whether the being is a person, an AI or a machine.
     * @param string $username The being's username. Where usernames must be email addresses, a person's or an AI's is their email address. A machine's is its name.
     * @param string|null $email Where a person or an AI is sent the email and the first sign-in code, when the username is not an email address.
     * @param list<int>|null $roleIds The IDs of the roles to offer that do not require a target. Not for a machine.
     * @param list<InviteTargetRow>|null $targets Roles on targets to offer: in each row, a target type, a target in it and the roles there. Not for a machine.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function create(
        BeingKind $kind,
        #[SensitiveParameter] string $username,
        #[SensitiveParameter] ?string $email = null,
        ?array $roleIds = null,
        ?array $targets = null,
        ?string $idempotencyKey = null,
    ): BeingCreated|CustomerAreaRefusal {
        $body = ['kind' => $kind->value, 'username' => $username];
        if ($email !== null) {
            $body['email'] = $email;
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
            path: '/beings',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : BeingCreated::fromAnswer(answer: $answer);
    }

    /**
     * Generate a one-time recovery link and code so a being (user) can regain access and reset their
     * password or set up another sign-in method.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function createRecoveryLink(
        int $beingId,
        ?string $idempotencyKey = null,
    ): RecoveryLinkAnswer|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/recovery_link",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : RecoveryLinkAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Offer roles on a target to a person. Roles are granted immediately if the person already has a role
     * on the target or an ancestor target; otherwise, the invite waits on their account page.
     *
     * @param string|null $targetUri The target's URI, as your app names it, such as organizations:6156. A new target is written with its display name and parents. Leave it out to choose a stored target by its target type and id instead.
     * @param string|null $displayName Human-readable name for the target. Required for new targets; leave empty to keep an existing target's current name.
     * @param list<int>|null $roleIds IDs of the target-scoped roles to assign on this target. At least one role ID is required.
     * @param int|null $targetTypeId The id of the target type the target is chosen from.
     * @param int|null $targetId The id of the target chosen in that target type.
     * @param int|null $childTargetTypeId Optional. The id of a target type directly beneath the first, to choose a target beneath the first target.
     * @param int|null $childTargetId Optional. The id of the target chosen in the child target type, directly beneath the first target.
     * @param list<TargetName>|null $parents Parent targets containing this target, ordered from immediate parent up to the top-level ancestor. New targets are created automatically. Each target records its immediate parent the first time one is specified and retains it thereafter.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function createRoleInvite(
        int $beingId,
        ?string $targetUri = null,
        ?string $displayName = null,
        ?array $roleIds = null,
        ?int $targetTypeId = null,
        ?int $targetId = null,
        ?int $childTargetTypeId = null,
        ?int $childTargetId = null,
        ?array $parents = null,
        ?string $idempotencyKey = null,
    ): BeingRolesOffered|CustomerAreaRefusal {
        $body = [];
        if ($targetUri !== null) {
            $body['target_uri'] = $targetUri;
        }
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($roleIds !== null) {
            $body['role_ids'] = array_map('strval', $roleIds);
        }
        if ($targetTypeId !== null) {
            $body['target_type_id'] = (string)$targetTypeId;
        }
        if ($targetId !== null) {
            $body['target_id'] = (string)$targetId;
        }
        if ($childTargetTypeId !== null) {
            $body['child_target_type_id'] = (string)$childTargetTypeId;
        }
        if ($childTargetId !== null) {
            $body['child_target_id'] = (string)$childTargetId;
        }
        if ($parents !== null) {
            $body['parents'] = array_map(static fn(TargetName $entry): array => [
                'uri' => $entry->uri,
                'display_name' => $entry->displayName,
            ], $parents);
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/role_invites",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : BeingRolesOffered::fromAnswer(answer: $answer);
    }

    /**
     * Delete a being (user or machine).
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $beingId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/beings/{$beingId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Unlink an external account from a being so the next sign-in with that account starts fresh.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function deleteExternalIdentity(
        int $beingId,
        int $identityId,
        ?string $idempotencyKey = null,
    ): BeingLinkedAccounts|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/beings/{$beingId}/external_identities/{$identityId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : BeingLinkedAccounts::fromAnswer(answer: $answer);
    }

    /**
     * Delete a deleted being permanently
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function deletePermanently(int $beingId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/permanent_deletion/{$beingId}",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * End (revoke) one of a being's sign-in sessions to log out that browser and its apps.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function endSignIn(
        int $beingId,
        int $signInId,
        ?string $idempotencyKey = null,
    ): BeingSignIns|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/beings/{$beingId}/sign_ins/{$signInId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : BeingSignIns::fromAnswer(answer: $answer);
    }

    /**
     * Show a being (user or machine), including where it is signed in (active sign-ins, sessions, and
     * logins), sign-in methods, linked external accounts, private data, targets, and roles.
     */
    public function get(int $beingId): BeingRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/beings/{$beingId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : BeingRecord::fromAnswer(answer: $answer);
    }

    /**
     * Show the solar system's beings (users) page, including recently deleted beings that can be restored.
     * Active beings and pending invites are listed by their searches.
     */
    public function getOverview(): BeingsOverview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/beings');
        return $answer instanceof CustomerAreaRefusal ? $answer : BeingsOverview::fromAnswer(answer: $answer);
    }

    /**
     * Search the solar system's beings (users) by username, in full or in part, and by kind.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param BeingSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param string|null $username Enter an exact username to match.
     * @param string|null $usernameContains Filter to the beings whose username contains this.
     * @param list<BeingKind>|null $kinds Kinds of beings to include. Leave empty to show all kinds.
     * @param list<int>|null $beingIds Only return these beings, from 1 to 100 IDs, for example the beings that appear on a page of a log. IDs that do not match a being in this solar system are left out. Leave it empty to search all beings.
     */
    public function list(
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?BeingSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        #[SensitiveParameter] ?string $username = null,
        #[SensitiveParameter] ?string $usernameContains = null,
        ?array $kinds = null,
        ?array $beingIds = null,
    ): BeingSearchAnswer|CustomerAreaRefusal {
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
        if ($username !== null) {
            $body['username'] = $username;
        }
        if ($usernameContains !== null) {
            $body['username_contains'] = $usernameContains;
        }
        if ($kinds !== null) {
            $body['kinds'] = array_map(static fn(BeingKind $case): int => $case->value, $kinds);
        }
        if ($beingIds !== null) {
            $body['being_ids'] = array_map('strval', $beingIds);
        }
        $answer = $this->send(requestType: CurlRequestType::POST_JSON, path: '/beings/search', body: $body);
        return $answer instanceof CustomerAreaRefusal ? $answer : BeingSearchAnswer::fromAnswer(answer: $answer);
    }

    /**
     * List the legal documents accepted by a being, newest first, including the version, timestamp, and
     * how each was presented.
     */
    public function listLegalAcceptances(int $beingId): BeingLegalAcceptances|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/beings/{$beingId}/legal_acceptances");
        return $answer instanceof CustomerAreaRefusal ? $answer : BeingLegalAcceptances::fromAnswer(answer: $answer);
    }

    /** Preview what will be removed when deleting a being (user or machine). */
    public function previewDeletion(int $beingId): DeletionPreview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/beings/{$beingId}/deletion");
        return $answer instanceof CustomerAreaRefusal ? $answer : DeletionPreview::fromAnswer(answer: $answer);
    }

    /** What deleting a deleted being permanently takes with it */
    public function previewPermanentDeletion(int $beingId): DeletionPreview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/beings/permanent_deletion/{$beingId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : DeletionPreview::fromAnswer(answer: $answer);
    }

    /**
     * Remove a type of sign-in method from a being (password, email addresses, passkeys, or authenticator
     * apps).
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function removeSignInMethod(
        int $beingId,
        SignInMethod $method,
        ?string $idempotencyKey = null,
    ): BeingMethods|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/beings/{$beingId}/methods/{$method->value}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : BeingMethods::fromAnswer(answer: $answer);
    }

    /**
     * Restore a being deleted within the undo window.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function restore(int $beingId, ?string $idempotencyKey = null): BeingRestoreAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/restore",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : BeingRestoreAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Send a verification link to the being's email address.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function sendEmailVerification(int $beingId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/email_verification",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Send the first sign-in email again to a user who hasn't signed in yet.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function sendFirstSignInEmail(int $beingId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/first_sign_in_email",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Set a being's roles that do not require a target.
     *
     * @param list<int> $roleIds Complete list of non-targeted role IDs the user should have. If you omit the solar system's default role, the user will be excluded from it.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function setRoles(
        int $beingId,
        array $roleIds,
        ?string $idempotencyKey = null,
    ): BeingRoles|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: "/beings/{$beingId}/roles",
            body: ['role_ids' => array_map('strval', $roleIds)],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : BeingRoles::fromAnswer(answer: $answer);
    }

    /**
     * Update the details of a being (user or machine).
     *
     * @param string|null $username The user's username. It must not already be taken in the solar system. Null leaves it as it is.
     * @param string|FieldValue|null $givenName The user's first name, or null for none.
     * @param string|FieldValue|null $familyName The user's last name, or null for none.
     * @param string|FieldValue|null $email The user's email address. An address you set or change here stays unverified until the user verifies it. Null empties it.
     * @param BeingKind|null $kind Kind of being: person, machine or AI. Person or AI is only for display. A machine is given roles at once, and changing a being into or out of one is refused. Sending back the kind the being already has changes nothing. Null leaves it as it is.
     * @param RecordStatus|null $status Whether the user can sign in: enabled or disabled. Invited users stay invited until they complete sign-up. Null leaves it as it is.
     * @param int|FieldValue|null $tokenLifetime Access token lifetime in minutes (1 to 60) for tokens issued using this being's program credentials. Leave empty to use the solar system's security setting. An API's own token lifetime can still shorten this. Longer lifetimes reduce token requests, but revoking a credential will not invalidate already-issued tokens until they expire, since apps verify tokens by signature alone. Null empties it.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function update(
        int $beingId,
        #[SensitiveParameter] ?string $username = null,
        #[SensitiveParameter] string|FieldValue|null $givenName = FieldValue::UNCHANGED,
        #[SensitiveParameter] string|FieldValue|null $familyName = FieldValue::UNCHANGED,
        #[SensitiveParameter] string|FieldValue|null $email = FieldValue::UNCHANGED,
        ?BeingKind $kind = null,
        ?RecordStatus $status = null,
        int|FieldValue|null $tokenLifetime = FieldValue::UNCHANGED,
        ?string $idempotencyKey = null,
    ): SavedBeing|CustomerAreaRefusal {
        $body = [];
        if ($username !== null) {
            $body['username'] = $username;
        }
        if ($givenName !== FieldValue::UNCHANGED) {
            $body['given_name'] = $givenName;
        }
        if ($familyName !== FieldValue::UNCHANGED) {
            $body['family_name'] = $familyName;
        }
        if ($email !== FieldValue::UNCHANGED) {
            $body['email'] = $email;
        }
        if ($kind !== null) {
            $body['kind'] = $kind->value;
        }
        if ($status !== null) {
            $body['status'] = $status->value;
        }
        if ($tokenLifetime !== FieldValue::UNCHANGED) {
            $body['token_lifetime'] = $tokenLifetime;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/beings/{$beingId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SavedBeing::fromAnswer(answer: $answer);
    }
}
