<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers;

use SensitiveParameter;
use ZanHosting\ZanAuth\_enum\FieldValue;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\_enum\SignUpPolicy;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto\ExternalProviderLine;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto\ExternalProviderRecord;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto\ExternalProviderSearchAnswer;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto\ExternalProvidersOverview;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto\NewAdminConsentLinkAnswer;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto\SamlConnectionSetup;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_enum\ExternalProviderSortColumn;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_enum\SignInProviderGroup;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function base64_encode;

/**
 * Every call of ZanAuth's API about one solar system's sign in providers. For what an app usually
 * needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthSignInProviders extends SolarSystemCalls
{
    /**
     * Make an admin consent link for the customer's IT administrator
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function createAdminConsentLink(
        int $connectionId,
        ?string $idempotencyKey = null,
    ): NewAdminConsentLinkAnswer|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/sign_in_providers/{$connectionId}/admin_consent_link",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : NewAdminConsentLinkAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Remove a sign-in provider connection and all account links created through it.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $connectionId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/sign_in_providers/{$connectionId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /** Show a sign-in provider connection and its profile configuration fields. */
    public function get(int $connectionId): ExternalProviderRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/sign_in_providers/{$connectionId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : ExternalProviderRecord::fromAnswer(answer: $answer);
    }

    /**
     * Show the sign-in providers page: the provider profiles available to connect in each group, and the
     * callback URL. The connections themselves are listed by the sign-in providers search.
     */
    public function getOverview(): ExternalProvidersOverview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/sign_in_providers');
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : ExternalProvidersOverview::fromAnswer(answer: $answer);
    }

    /**
     * Search the solar system's sign-in provider connections.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param ExternalProviderSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param SignInProviderGroup|null $connectionGroup Filter by group: social connections, or enterprise connections. Leave it empty to search both.
     * @param string|null $displayName Filter by part of the connection's name.
     */
    public function list(
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?ExternalProviderSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        ?SignInProviderGroup $connectionGroup = null,
        ?string $displayName = null,
    ): ExternalProviderSearchAnswer|CustomerAreaRefusal {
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
        if ($connectionGroup !== null) {
            $body['connection_group'] = $connectionGroup->value;
        }
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        $answer = $this->send(requestType: CurlRequestType::POST_JSON, path: '/sign_in_providers/search', body: $body);
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : ExternalProviderSearchAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Choose which attributes from your SAML provider fill in each person's details.
     *
     * @param string|null $subject The attribute that identifies the person and never changes. Leave it empty to use the NameID from the response, which then needs to be persistent or an email address.
     * @param string|null $email The attribute with the person's email address. Leave it empty to use the NameID when it's an email address.
     * @param string|null $givenName The attribute with the person's given name.
     * @param string|null $familyName The attribute with the person's family name.
     * @param string|null $displayName The attribute with the person's display name.
     * @param string|null $username The attribute used as the person's username when this solar system doesn't require an email address.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function setSamlAttributes(
        int $connectionId,
        ?string $subject,
        ?string $email,
        ?string $givenName,
        ?string $familyName,
        ?string $displayName,
        ?string $username,
        ?string $idempotencyKey = null,
    ): SamlConnectionSetup|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: "/sign_in_providers/{$connectionId}/saml_attributes",
            body: [
                'subject' => $subject,
                'email' => $email,
                'given_name' => $givenName,
                'family_name' => $familyName,
                'display_name' => $displayName,
                'username' => $username,
            ],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SamlConnectionSetup::fromAnswer(answer: $answer);
    }

    /**
     * Enable or disable a sign-in provider connection for sign-in.
     *
     * @param RecordStatus $status Whether this connection's button appears on sign-in pages: enabled or disabled. New connections start disabled, can only be enabled after Check settings succeeds, and are automatically disabled if updated settings fail validation.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function setStatus(
        int $connectionId,
        RecordStatus $status,
        ?string $idempotencyKey = null,
    ): ExternalProviderLine|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: "/sign_in_providers/{$connectionId}/status",
            body: ['status' => $status->value],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : ExternalProviderLine::fromAnswer(answer: $answer);
    }

    /**
     * Update a sign-in provider connection's settings.
     *
     * @param string|null $displayName Your company's name, for example. The button puts "Continue with" or "Sign in with" before it. Null leaves it as it is.
     * @param int|null $buttonOrder Where the connection's button goes among the sign-in buttons, with lower numbers shown first. Null leaves it as it is.
     * @param SignUpPolicy|null $signUpPolicy Whether signing in with this provider can create an account: follows the solar system's sign-up setting, lets anyone create one, and lets in only people who already have an account. Null leaves it as it is.
     * @param string|FieldValue|null $clientId The client ID of your app at the provider, up to 255 characters. Null empties it.
     * @param string|FieldValue|null $clientSecret Sent only to the provider and never shown again. If omitted or left blank during an update, the previously saved secret is kept. Null empties it.
     * @param string|FieldValue|null $issuer Your provider's issuer URL, for profiles that require you to configure the issuer. For a SAML provider, this stores the entity ID read from its metadata. Null empties it.
     * @param string|FieldValue|null $tenantId Your tenant ID at the provider, such as your Microsoft Entra directory ID or your Google Workspace domain, up to 255 characters. Where the provider's profile checks it, only accounts in that directory or domain can sign in. Null empties it.
     * @param string|FieldValue|null $teamId Your team ID at the provider, such as your Apple Developer team ID, up to 64 characters. ZanAuth signs the client secret for each token request as this team. Null empties it.
     * @param string|FieldValue|null $keyId ID of the private key created at the provider (such as an Apple key ID), up to 64 characters. ZanAuth includes it in the signed client secret for each token request. Null empties it.
     * @param string|FieldValue|null $privateKey Used only to authenticate with the provider and never shown again. If omitted or left blank during an update, the previously saved key is kept. Null empties it.
     * @param string|FieldValue|null $metadataUrl HTTPS URL of your SAML provider's metadata, refetched each time Check settings runs. Null if metadata was uploaded as a file instead.
     * @param string|FieldValue|null $clientSecretExpiresOn The day your provider says this secret expires. The people who manage this solar system's settings are reminded each day from 7 days before. Leave it empty if the secret does not expire. Null empties it.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function update(
        int $connectionId,
        ?string $displayName = null,
        ?int $buttonOrder = null,
        ?SignUpPolicy $signUpPolicy = null,
        string|FieldValue|null $clientId = FieldValue::UNCHANGED,
        #[SensitiveParameter] string|FieldValue|null $clientSecret = FieldValue::UNCHANGED,
        string|FieldValue|null $issuer = FieldValue::UNCHANGED,
        string|FieldValue|null $tenantId = FieldValue::UNCHANGED,
        string|FieldValue|null $teamId = FieldValue::UNCHANGED,
        string|FieldValue|null $keyId = FieldValue::UNCHANGED,
        #[SensitiveParameter] string|FieldValue|null $privateKey = FieldValue::UNCHANGED,
        string|FieldValue|null $metadataUrl = FieldValue::UNCHANGED,
        string|FieldValue|null $clientSecretExpiresOn = FieldValue::UNCHANGED,
        ?string $idempotencyKey = null,
    ): ExternalProviderLine|CustomerAreaRefusal {
        $body = [];
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($buttonOrder !== null) {
            $body['button_order'] = $buttonOrder;
        }
        if ($signUpPolicy !== null) {
            $body['sign_up_policy'] = $signUpPolicy->value;
        }
        if ($clientId !== FieldValue::UNCHANGED) {
            $body['client_id'] = $clientId;
        }
        if ($clientSecret !== FieldValue::UNCHANGED) {
            $body['client_secret'] = $clientSecret;
        }
        if ($issuer !== FieldValue::UNCHANGED) {
            $body['issuer'] = $issuer;
        }
        if ($tenantId !== FieldValue::UNCHANGED) {
            $body['tenant_id'] = $tenantId;
        }
        if ($teamId !== FieldValue::UNCHANGED) {
            $body['team_id'] = $teamId;
        }
        if ($keyId !== FieldValue::UNCHANGED) {
            $body['key_id'] = $keyId;
        }
        if ($privateKey !== FieldValue::UNCHANGED) {
            $body['private_key'] = $privateKey;
        }
        if ($metadataUrl !== FieldValue::UNCHANGED) {
            $body['metadata_url'] = $metadataUrl;
        }
        if ($clientSecretExpiresOn !== FieldValue::UNCHANGED) {
            $body['client_secret_expires_on'] = $clientSecretExpiresOn;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/sign_in_providers/{$connectionId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : ExternalProviderLine::fromAnswer(answer: $answer);
    }

    /**
     * Upload a SAML sign-in provider's metadata file when ZanAuth cannot fetch it by URL.
     *
     * @param string $metadata Your provider's SAML metadata file: the XML file you can download from its settings. Give the file's bytes. It must be application/xml or text/plain, up to 1.00 MiB.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function uploadSamlMetadata(
        int $connectionId,
        string $metadata,
        ?string $idempotencyKey = null,
    ): SamlConnectionSetup|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/sign_in_providers/{$connectionId}/saml_metadata",
            body: ['metadata' => base64_encode($metadata)],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SamlConnectionSetup::fromAnswer(answer: $answer);
    }

    /**
     * Check the connection's settings against the provider.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function validate(
        int $connectionId,
        ?string $idempotencyKey = null,
    ): ExternalProviderLine|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/sign_in_providers/{$connectionId}/validation",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : ExternalProviderLine::fromAnswer(answer: $answer);
    }
}
