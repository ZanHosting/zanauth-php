<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\solar_systems;

use SensitiveParameter;
use ZanHosting\ZanAuth\_enum\FieldValue;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\DeletionPreview;
use ZanHosting\ZanAuth\customer_area\_enum\GraphRange;
use ZanHosting\ZanAuth\customer_area\_enum\Language;
use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\_enum\TokenSigningAlgorithm;
use ZanHosting\ZanAuth\customer_area\_enum\UsernameEmailRule;
use ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_dto\CredentialEndsAnswer;
use ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_dto\SolarSystemRecord;
use ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_dto\SolarSystemSettings;
use ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_enum\CredentialEndKind;
use ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_enum\CredentialEndsSortColumn;
use ZanHosting\ZanAuth\customer_area\GalaxyCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_map;
use function http_build_query;

/** Every call of ZanAuth's API about one galaxy's solar systems. */
final readonly class ZanAuthGalaxySolarSystems extends GalaxyCalls
{
    /**
     * Create a solar system.
     *
     * @param string $displayName The solar system's name, as shown on its sign-in pages and in the emails it sends.
     * @param string|null $subdomain The address where people sign in. It is filled in from the name, and you can change it.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     * @return int|CustomerAreaRefusal The new record's id.
     */
    public function create(
        string $displayName,
        ?string $subdomain = null,
        ?string $idempotencyKey = null,
    ): int|CustomerAreaRefusal {
        $body = ['display_name' => $displayName];
        if ($subdomain !== null) {
            $body['subdomain'] = $subdomain;
        }
        return $this->sendForNewId(
            requestType: CurlRequestType::POST_JSON,
            path: '/solar_systems',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
    }

    /**
     * Delete the solar system and everything in it.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $solarSystemId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/solar_systems/{$solarSystemId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Delete a deleted solar system permanently
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function deletePermanently(int $solarSystemId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/solar_systems/permanent_deletion/{$solarSystemId}",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Show the solar system's dashboard, including its quotas and usage.
     *
     * @param GraphRange|null $range The time range for the page's graphs: day, week, month or year. If the requested range is not offered, the page falls back to its first available range.
     */
    public function get(int $solarSystemId, ?GraphRange $range = null): SolarSystemRecord|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::GET,
            path: "/solar_systems/{$solarSystemId}?"
                . http_build_query(data: ['range' => $range?->value], arg_separator: '&'),
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SolarSystemRecord::fromAnswer(answer: $answer);
    }

    /**
     * Search a solar system's expiring credentials
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param CredentialEndsSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param CredentialEndKind|null $kind The kind of credential to list: client secrets, static keys or public keys of machines and people, or the client secrets of sign-in providers. Listing provider client secrets requires planets:read.
     * @param string|null $endsOnOrAfter The first day to list, in UTC. Credentials that end on this day or later are listed. Defaults to yesterday.
     * @param string|null $endsOnOrBefore The last day to list, in UTC. Credentials that end on this day or earlier are listed. Defaults to 7 days from today.
     */
    public function listAlerts(
        int $solarSystemId,
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?CredentialEndsSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        ?CredentialEndKind $kind = null,
        ?string $endsOnOrAfter = null,
        ?string $endsOnOrBefore = null,
    ): CredentialEndsAnswer|CustomerAreaRefusal {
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
        if ($kind !== null) {
            $body['kind'] = $kind->value;
        }
        if ($endsOnOrAfter !== null) {
            $body['ends_on_or_after'] = $endsOnOrAfter;
        }
        if ($endsOnOrBefore !== null) {
            $body['ends_on_or_before'] = $endsOnOrBefore;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/solar_systems/{$solarSystemId}/alerts/search",
            body: $body,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : CredentialEndsAnswer::fromAnswer(answer: $answer);
    }

    /** Preview what will be removed when deleting a solar system. */
    public function previewDeletion(int $solarSystemId): DeletionPreview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/solar_systems/{$solarSystemId}/deletion");
        return $answer instanceof CustomerAreaRefusal ? $answer : DeletionPreview::fromAnswer(answer: $answer);
    }

    /** What deleting a deleted solar system permanently takes with it */
    public function previewPermanentDeletion(int $solarSystemId): DeletionPreview|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::GET,
            path: "/solar_systems/permanent_deletion/{$solarSystemId}",
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : DeletionPreview::fromAnswer(answer: $answer);
    }

    /**
     * Restore a solar system deleted within the undo window, along with everything deleted with it.
     * Whoever restores it becomes its Admin.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function restore(int $solarSystemId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/solar_systems/{$solarSystemId}/restore",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Configure which profile fields are requested or required at sign-up.
     *
     * @param UsernameEmailRule $usernameEmailRule Allowed username format: anything except an email address, anything including an email address, or email address only.
     * @param RecordStatus $givenName Whether sign-up asks for a first name: disabled when it is not asked, enabled when optional, or required.
     * @param RecordStatus $middleName Whether sign-up asks for a middle name: disabled when it is not asked, enabled when optional, or required.
     * @param RecordStatus $familyName Whether sign-up asks for a last name: disabled when it is not asked, enabled when optional, or required.
     * @param RecordStatus $name Whether sign-up asks for a display name: disabled when it is not asked, enabled when optional, or required.
     * @param RecordStatus $nickname Whether sign-up asks for a nickname: disabled when it is not asked, enabled when optional, or required.
     * @param RecordStatus|null $email Whether sign-up asks for an email address: disabled when it is not asked, enabled when optional, or required. Leave it out to keep the current setting. While usernames must be email addresses, the email is always required and this setting is kept for later.
     * @param bool|null $emailMustBeVerified Whether a user's email address must be verified. If omitted, the stored setting stays as it is.
     * @param RecordStatus $phoneNumber Whether sign-up asks for a phone number: disabled when it is not asked, enabled when optional, or required.
     * @param RecordStatus $address Whether sign-up asks for a postal address: disabled when it is not asked, enabled when optional, or required.
     * @param RecordStatus $picture Whether sign-up asks for a picture URL: disabled when it is not asked, enabled when optional, or required.
     * @param RecordStatus $website Whether sign-up asks for a website: disabled when it is not asked, enabled when optional, or required.
     * @param RecordStatus $profile Whether sign-up asks for a profile URL: disabled when it is not asked, enabled when optional, or required.
     * @param RecordStatus $gender Whether sign-up asks for a gender: disabled when it is not asked, enabled when optional, or required.
     * @param RecordStatus $birthdate Whether sign-up asks for a birthdate: disabled when it is not asked, enabled when optional, or required.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function setSignUpFields(
        int $solarSystemId,
        UsernameEmailRule $usernameEmailRule,
        RecordStatus $givenName,
        RecordStatus $middleName,
        RecordStatus $familyName,
        RecordStatus $name,
        RecordStatus $nickname,
        RecordStatus $phoneNumber,
        RecordStatus $address,
        RecordStatus $picture,
        RecordStatus $website,
        RecordStatus $profile,
        RecordStatus $gender,
        RecordStatus $birthdate,
        ?RecordStatus $email = null,
        ?bool $emailMustBeVerified = null,
        ?string $idempotencyKey = null,
    ): ?CustomerAreaRefusal {
        $body = [
            'username_email_option' => $usernameEmailRule->value,
            'given_name' => $givenName->value,
            'middle_name' => $middleName->value,
            'family_name' => $familyName->value,
            'name' => $name->value,
            'nickname' => $nickname->value,
            'phone_number' => $phoneNumber->value,
            'address' => $address->value,
            'picture' => $picture->value,
            'website' => $website->value,
            'profile' => $profile->value,
            'gender' => $gender->value,
            'birthdate' => $birthdate->value,
        ];
        if ($email !== null) {
            $body['email'] = $email->value;
        }
        if ($emailMustBeVerified !== null) {
            $body['email_must_be_verified'] = $emailMustBeVerified;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: "/solar_systems/{$solarSystemId}/sign_up_fields",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Change the solar system's settings.
     *
     * @param string|null $displayName The solar system's name, as shown on its sign-in pages and in the emails it sends. Null leaves it as it is.
     * @param string|FieldValue|null $redirectUri Fallback URL where users are redirected after signing out when no allowed planet logout redirect URI is provided. Null empties it.
     * @param string|FieldValue|null $audUrnPart This solar system's segment of the audience URN checked in the access token aud claim. Null empties it.
     * @param bool|null $inviteOnly Whether only invited people can sign up. Null leaves it as it is.
     * @param bool|null $sendsToOtherSolarSystemsByEmailDomain Someone who types a work email is sent to sign in at your other solar system that has proved its domain. Your app needs an initiate login address. Null leaves it as it is.
     * @param int|FieldValue|null $defaultRoleId The role automatically assigned to everyone who signs up. Null empties it.
     * @param bool|null $poweredByZanauthShown Whether the sign-in pages show the "Powered by ZanAuth" credit. Only a paid ZanAuth plan can turn it off. Null leaves it as it is.
     * @param TokenSigningAlgorithm|null $tokenSigningAlgo This field sets the algorithm used to sign the ID tokens of all planets in the solar system and the access tokens issued for them (OpenID Connect's id_token_signed_response_alg). Valid values are EdDSA, ES384, RS256 (4096-bit RSA key), ML-DSA-44, ML-DSA-65, and ML-DSA-87. Only the values in tokenSigningAlgosOffered are accepted. A change takes effect at midnight UTC one to two days after it is saved, and tokenSigningAlgosByDay in the solar system's settings shows the algorithm for each day. The new algorithm's key is published in the key set a full day before it is used, and tokens signed with the previous algorithm stay valid until they expire. Null leaves it as it is.
     * @param bool|null $tokenSigningAlgoStartsNow Whether to start signing with the algorithm in tokenSigningAlgo immediately instead of waiting for the scheduled date. Generates today's and tomorrow's keys right away; previously signed tokens remain valid until they expire. Apps that cache the key set may reject new tokens for up to an hour. Null leaves it as it is.
     * @param bool|null $expiryRemindersEmailed ZanAuth emails the people who manage this solar system's machines and settings each day from 7 days before a machine credential or a sign-in provider's secret expires, and a person about their own keys. Null leaves it as it is.
     * @param string|FieldValue|null $expiryReminderEmailAddress An address that gets every reminder this solar system's managers get, such as a shared inbox or a ticket queue. Its emails are written in the language you use now. Leave it empty to send none. Null empties it.
     * @param list<Language>|null $hostedPageLanguages The languages offered on this solar system's sign-in, account, and consent pages. When only one language is selected, the pages show no language menu and always use that language, regardless of the browser's language preference. An empty list, or a list with every language ZanAuth offers, enables all of them, including any added later. Null leaves it as it is.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function update(
        int $solarSystemId,
        ?string $displayName = null,
        string|FieldValue|null $redirectUri = FieldValue::UNCHANGED,
        string|FieldValue|null $audUrnPart = FieldValue::UNCHANGED,
        ?bool $inviteOnly = null,
        ?bool $sendsToOtherSolarSystemsByEmailDomain = null,
        int|FieldValue|null $defaultRoleId = FieldValue::UNCHANGED,
        ?bool $poweredByZanauthShown = null,
        ?TokenSigningAlgorithm $tokenSigningAlgo = null,
        ?bool $tokenSigningAlgoStartsNow = null,
        ?bool $expiryRemindersEmailed = null,
        #[SensitiveParameter] string|FieldValue|null $expiryReminderEmailAddress = FieldValue::UNCHANGED,
        ?array $hostedPageLanguages = null,
        ?string $idempotencyKey = null,
    ): SolarSystemSettings|CustomerAreaRefusal {
        $body = [];
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($redirectUri !== FieldValue::UNCHANGED) {
            $body['redirect_uri'] = $redirectUri;
        }
        if ($audUrnPart !== FieldValue::UNCHANGED) {
            $body['aud_urn_part'] = $audUrnPart;
        }
        if ($inviteOnly !== null) {
            $body['invite_only'] = $inviteOnly;
        }
        if ($sendsToOtherSolarSystemsByEmailDomain !== null) {
            $body['sends_to_other_solar_systems_by_email_domain'] = $sendsToOtherSolarSystemsByEmailDomain;
        }
        if ($defaultRoleId !== FieldValue::UNCHANGED) {
            $body['default_role_id'] = $defaultRoleId === null ? null : (string)$defaultRoleId;
        }
        if ($poweredByZanauthShown !== null) {
            $body['powered_by_zanauth_shown'] = $poweredByZanauthShown;
        }
        if ($tokenSigningAlgo !== null) {
            $body['token_signing_algo'] = $tokenSigningAlgo->value;
        }
        if ($tokenSigningAlgoStartsNow !== null) {
            $body['token_signing_algo_starts_now'] = $tokenSigningAlgoStartsNow;
        }
        if ($expiryRemindersEmailed !== null) {
            $body['expiry_reminders_emailed'] = $expiryRemindersEmailed;
        }
        if ($expiryReminderEmailAddress !== FieldValue::UNCHANGED) {
            $body['expiry_reminder_email_address'] = $expiryReminderEmailAddress;
        }
        if ($hostedPageLanguages !== null) {
            $body['hosted_page_languages'] = array_map(
                static fn(Language $case): int => $case->value,
                $hostedPageLanguages,
            );
        }
        $answer = $this->send(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/solar_systems/{$solarSystemId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SolarSystemSettings::fromAnswer(answer: $answer);
    }
}
