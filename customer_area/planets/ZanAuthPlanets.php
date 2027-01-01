<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets;

use ZanHosting\ZanAuth\_enum\FieldValue;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\DeletionPreview;
use ZanHosting\ZanAuth\customer_area\_enum\GraphRange;
use ZanHosting\ZanAuth\customer_area\_enum\OAuthClientType;
use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\planets\_dto\ClientSecretAnswer;
use ZanHosting\ZanAuth\customer_area\planets\_dto\PlanetCredentialsPage;
use ZanHosting\ZanAuth\customer_area\planets\_dto\PlanetRecord;
use ZanHosting\ZanAuth\customer_area\planets\_dto\PlanetRestoreAnswer;
use ZanHosting\ZanAuth\customer_area\planets\_dto\PlanetSearchAnswer;
use ZanHosting\ZanAuth\customer_area\planets\_dto\PlanetSettings;
use ZanHosting\ZanAuth\customer_area\planets\_dto\PlanetSettingsPage;
use ZanHosting\ZanAuth\customer_area\planets\_dto\PlanetsOverview;
use ZanHosting\ZanAuth\customer_area\planets\_enum\OAuthScope;
use ZanHosting\ZanAuth\customer_area\planets\_enum\PlanetSortColumn;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_map;
use function http_build_query;

/**
 * Every call of ZanAuth's API about one solar system's planets. For what an app usually needs, take
 * ZanAuthCustomerArea.
 */
final readonly class ZanAuthPlanets extends SolarSystemCalls
{
    /**
     * Create a planet.
     *
     * @param string $displayName The planet's name, which users see when they sign in.
     * @param OAuthClientType $clientType The kind of OAuth client: confidential (a server that can keep a secret) or public (a browser or mobile app that relies on PKCE alone).
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     * @return int|CustomerAreaRefusal The new record's id.
     */
    public function create(
        string $displayName,
        OAuthClientType $clientType,
        ?string $idempotencyKey = null,
    ): int|CustomerAreaRefusal {
        return $this->sendForNewId(
            requestType: CurlRequestType::POST_JSON,
            path: '/planets',
            body: ['display_name' => $displayName, 'client_type' => $clientType->value],
            idempotencyKey: $idempotencyKey,
        );
    }

    /**
     * Issue the planet a new secret.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function createClientSecret(
        int $planetId,
        ?string $idempotencyKey = null,
    ): ClientSecretAnswer|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/planets/{$planetId}/client_secret",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : ClientSecretAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Delete the planet.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $planetId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/planets/{$planetId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Delete a deleted app permanently
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function deletePermanently(int $planetId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/planets/permanent_deletion/{$planetId}",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Show the planet's dashboard.
     *
     * @param GraphRange|null $range The time range for the page's graphs: day, week, month or year. If the requested range is not offered, the page falls back to its first available range.
     */
    public function get(int $planetId, ?GraphRange $range = null): PlanetRecord|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::GET,
            path: "/planets/{$planetId}?" . http_build_query(data: ['range' => $range?->value], arg_separator: '&'),
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : PlanetRecord::fromAnswer(answer: $answer);
    }

    /** Show the planet's credentials. */
    public function getCredentials(int $planetId): PlanetCredentialsPage|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/planets/{$planetId}/credentials");
        return $answer instanceof CustomerAreaRefusal ? $answer : PlanetCredentialsPage::fromAnswer(answer: $answer);
    }

    /**
     * Show the solar system's planets (apps) page, including recently deleted planets that can be
     * restored. Active planets are listed by the planets search.
     */
    public function getOverview(): PlanetsOverview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/planets');
        return $answer instanceof CustomerAreaRefusal ? $answer : PlanetsOverview::fromAnswer(answer: $answer);
    }

    /** Show the planet's settings, including its profile fields. */
    public function getSettings(int $planetId): PlanetSettingsPage|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/planets/{$planetId}/settings");
        return $answer instanceof CustomerAreaRefusal ? $answer : PlanetSettingsPage::fromAnswer(answer: $answer);
    }

    /**
     * Search the solar system's planets.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param PlanetSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param string|null $displayName Filter by part of the planet's name.
     */
    public function list(
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?PlanetSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        ?string $displayName = null,
    ): PlanetSearchAnswer|CustomerAreaRefusal {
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
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        $answer = $this->send(requestType: CurlRequestType::POST_JSON, path: '/planets/search', body: $body);
        return $answer instanceof CustomerAreaRefusal ? $answer : PlanetSearchAnswer::fromAnswer(answer: $answer);
    }

    /** Preview what will be removed when deleting a planet. */
    public function previewDeletion(int $planetId): DeletionPreview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/planets/{$planetId}/deletion");
        return $answer instanceof CustomerAreaRefusal ? $answer : DeletionPreview::fromAnswer(answer: $answer);
    }

    /** What deleting a deleted app permanently takes with it */
    public function previewPermanentDeletion(int $planetId): DeletionPreview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/planets/permanent_deletion/{$planetId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : DeletionPreview::fromAnswer(answer: $answer);
    }

    /**
     * Restore a planet deleted within the undo window, along with its resources and permissions.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function restore(int $planetId, ?string $idempotencyKey = null): PlanetRestoreAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/planets/{$planetId}/restore",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : PlanetRestoreAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Configure a planet's profile field requirements, allowing stricter overrides than the solar system
     * baseline.
     *
     * @param RecordStatus|null $givenName How this planet (app) asks for a first name: disabled when it is not asked, enabled when optional, or required, or null to follow the solar system. It can never ask for less than the solar system does.
     * @param RecordStatus|null $middleName How this planet (app) asks for a middle name: disabled when it is not asked, enabled when optional, or required, or null to follow the solar system. It can never ask for less than the solar system does.
     * @param RecordStatus|null $familyName How this planet (app) asks for a last name: disabled when it is not asked, enabled when optional, or required, or null to follow the solar system. It can never ask for less than the solar system does.
     * @param RecordStatus|null $name How this planet (app) asks for a display name: disabled when it is not asked, enabled when optional, or required, or null to follow the solar system. It can never ask for less than the solar system does.
     * @param RecordStatus|null $nickname How this planet (app) asks for a nickname: disabled when it is not asked, enabled when optional, or required, or null to follow the solar system. It can never ask for less than the solar system does.
     * @param RecordStatus|null $email How this planet (app) asks for an email address: disabled when it is not asked, enabled when optional, or required, or null to follow the solar system. It can never ask for less than the solar system does.
     * @param RecordStatus|null $phoneNumber How this planet (app) asks for a phone number: disabled when it is not asked, enabled when optional, or required, or null to follow the solar system. It can never ask for less than the solar system does.
     * @param RecordStatus|null $address How this planet (app) asks for a postal address: disabled when it is not asked, enabled when optional, or required, or null to follow the solar system. It can never ask for less than the solar system does.
     * @param RecordStatus|null $picture How this planet (app) asks for a picture URL: disabled when it is not asked, enabled when optional, or required, or null to follow the solar system. It can never ask for less than the solar system does.
     * @param RecordStatus|null $website How this planet (app) asks for a website: disabled when it is not asked, enabled when optional, or required, or null to follow the solar system. It can never ask for less than the solar system does.
     * @param RecordStatus|null $profile How this planet (app) asks for a profile URL: disabled when it is not asked, enabled when optional, or required, or null to follow the solar system. It can never ask for less than the solar system does.
     * @param RecordStatus|null $gender How this planet (app) asks for gender: disabled when it is not asked, enabled when optional, or required, or null to follow the solar system. It can never ask for less than the solar system does.
     * @param RecordStatus|null $birthdate How this planet (app) asks for a birthdate: disabled when it is not asked, enabled when optional, or required, or null to follow the solar system. It can never ask for less than the solar system does.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function setProfileFields(
        int $planetId,
        ?RecordStatus $givenName = null,
        ?RecordStatus $middleName = null,
        ?RecordStatus $familyName = null,
        ?RecordStatus $name = null,
        ?RecordStatus $nickname = null,
        ?RecordStatus $email = null,
        ?RecordStatus $phoneNumber = null,
        ?RecordStatus $address = null,
        ?RecordStatus $picture = null,
        ?RecordStatus $website = null,
        ?RecordStatus $profile = null,
        ?RecordStatus $gender = null,
        ?RecordStatus $birthdate = null,
        ?string $idempotencyKey = null,
    ): ?CustomerAreaRefusal {
        $body = [];
        if ($givenName !== null) {
            $body['given_name'] = $givenName->value;
        }
        if ($middleName !== null) {
            $body['middle_name'] = $middleName->value;
        }
        if ($familyName !== null) {
            $body['family_name'] = $familyName->value;
        }
        if ($name !== null) {
            $body['name'] = $name->value;
        }
        if ($nickname !== null) {
            $body['nickname'] = $nickname->value;
        }
        if ($email !== null) {
            $body['email'] = $email->value;
        }
        if ($phoneNumber !== null) {
            $body['phone_number'] = $phoneNumber->value;
        }
        if ($address !== null) {
            $body['address'] = $address->value;
        }
        if ($picture !== null) {
            $body['picture'] = $picture->value;
        }
        if ($website !== null) {
            $body['website'] = $website->value;
        }
        if ($profile !== null) {
            $body['profile'] = $profile->value;
        }
        if ($gender !== null) {
            $body['gender'] = $gender->value;
        }
        if ($birthdate !== null) {
            $body['birthdate'] = $birthdate->value;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: "/planets/{$planetId}/profile_fields",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Change the planet's settings.
     *
     * @param string|null $displayName The planet's name, which users see when they sign in. Null leaves it as it is.
     * @param string|FieldValue|null $audUrnPart This planet's segment of the audience URN checked in the access token aud claim. Null empties it.
     * @param OAuthClientType|null $clientType OAuth client type: confidential, for a server that can store a secret or public, for a browser or mobile app using PKCE alone. Null leaves it as it is.
     * @param bool|null $pkceRequired When this setting is on, every sign-in to the app must send a PKCE challenge (S256). Turn it off only if the app is confidential and its OpenID Connect library cannot send a challenge. With it off, a sign-in without a challenge must ask for the openid scope and send a nonce, and the app must check that nonce in the ID token. Null leaves it as it is.
     * @param string|null $redirectUris Allowed redirect URIs after sign-in, one per line. Null leaves it as it is.
     * @param string|null $logoutRedirectUris Allowed redirect URIs after sign-out, one per line. Null leaves it as it is.
     * @param bool|null $personConsentRequired When this setting is on, each person consents to the app, chooses its permissions, and can revoke it on their account page. People already signed in will have to sign in again and consent. Null leaves it as it is.
     * @param string|FieldValue|null $initiateLoginUri An https:// URL of this app that starts a sign-in and receives invite links (initiate_login_uri). It must pass the za_invite_key it receives on to the authorize request. Leave empty if this planet does not accept invites. Null empties it.
     * @param list<OAuthScope>|null $scopes Scopes this planet can request: 1 (openid), 2 (profile), 3 (email), 4 (address), 5 (phone), and 100 (offline_access). Null leaves it as it is.
     * @param string|null $apiUrls HTTPS URLs of the APIs this planet serves, one per line. Programs can pass any listed URL, or any address below it, as the resource when requesting a token. If left empty, any URL under the origin of one of this planet's HTTPS redirect URIs identifies it, unless another planet in this solar system shares that origin. Null leaves it as it is.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function update(
        int $planetId,
        ?string $displayName = null,
        string|FieldValue|null $audUrnPart = FieldValue::UNCHANGED,
        ?OAuthClientType $clientType = null,
        ?bool $pkceRequired = null,
        ?string $redirectUris = null,
        ?string $logoutRedirectUris = null,
        ?bool $personConsentRequired = null,
        string|FieldValue|null $initiateLoginUri = FieldValue::UNCHANGED,
        ?array $scopes = null,
        ?string $apiUrls = null,
        ?string $idempotencyKey = null,
    ): PlanetSettings|CustomerAreaRefusal {
        $body = [];
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($audUrnPart !== FieldValue::UNCHANGED) {
            $body['aud_urn_part'] = $audUrnPart;
        }
        if ($clientType !== null) {
            $body['client_type'] = $clientType->value;
        }
        if ($pkceRequired !== null) {
            $body['pkce_required'] = $pkceRequired;
        }
        if ($redirectUris !== null) {
            $body['redirect_uris'] = $redirectUris;
        }
        if ($logoutRedirectUris !== null) {
            $body['logout_redirect_uris'] = $logoutRedirectUris;
        }
        if ($personConsentRequired !== null) {
            $body['person_consent_required'] = $personConsentRequired;
        }
        if ($initiateLoginUri !== FieldValue::UNCHANGED) {
            $body['initiate_login_uri'] = $initiateLoginUri;
        }
        if ($scopes !== null) {
            $body['scopes'] = array_map(static fn(OAuthScope $case): int => $case->value, $scopes);
        }
        if ($apiUrls !== null) {
            $body['api_urls'] = $apiUrls;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/planets/{$planetId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : PlanetSettings::fromAnswer(answer: $answer);
    }
}
