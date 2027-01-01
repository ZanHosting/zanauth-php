<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\profiles;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_enum\SignUpPolicy;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\profiles\_dto\ExternalProviderProfileRecord;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about the profiles of one solar system's sign in providers. For what an
 * app usually needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthSignInProviderProfiles extends SolarSystemCalls
{
    /**
     * Connect a sign-in provider from its profile.
     *
     * @param string|null $displayName Your company's name, for example. The button puts "Continue with" or "Sign in with" before it.
     * @param int|null $buttonOrder Where the connection's button goes among the sign-in buttons, with lower numbers shown first.
     * @param SignUpPolicy $signUpPolicy Whether signing in with this provider can create an account: follows the solar system's sign-up setting, lets anyone create one, and lets in only people who already have an account.
     * @param string|null $clientId The client ID of your app at the provider, up to 255 characters.
     * @param string|null $clientSecret Sent only to the provider and never shown again. If omitted or left blank during an update, the previously saved secret is kept.
     * @param string|null $issuer Your provider's issuer URL, for profiles that require you to configure the issuer. For a SAML provider, this stores the entity ID read from its metadata.
     * @param string|null $tenantId Your tenant ID at the provider, such as your Microsoft Entra directory ID or your Google Workspace domain, up to 255 characters. Where the provider's profile checks it, only accounts in that directory or domain can sign in.
     * @param string|null $teamId Your team ID at the provider, such as your Apple Developer team ID, up to 64 characters. ZanAuth signs the client secret for each token request as this team.
     * @param string|null $keyId ID of the private key created at the provider (such as an Apple key ID), up to 64 characters. ZanAuth includes it in the signed client secret for each token request.
     * @param string|null $privateKey Used only to authenticate with the provider and never shown again. If omitted or left blank during an update, the previously saved key is kept.
     * @param string|null $metadataUrl HTTPS URL of your SAML provider's metadata, refetched each time Check settings runs. Null if metadata was uploaded as a file instead.
     * @param string|null $clientSecretExpiresOn The day your provider says this secret expires. The people who manage this solar system's settings are reminded each day from 7 days before. Leave it empty if the secret does not expire.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     * @return int|CustomerAreaRefusal The new record's id.
     */
    public function create(
        int $providerProfileId,
        SignUpPolicy $signUpPolicy,
        ?string $displayName = null,
        ?int $buttonOrder = null,
        ?string $clientId = null,
        #[SensitiveParameter] ?string $clientSecret = null,
        ?string $issuer = null,
        ?string $tenantId = null,
        ?string $teamId = null,
        ?string $keyId = null,
        #[SensitiveParameter] ?string $privateKey = null,
        ?string $metadataUrl = null,
        ?string $clientSecretExpiresOn = null,
        ?string $idempotencyKey = null,
    ): int|CustomerAreaRefusal {
        $body = ['sign_up_policy' => $signUpPolicy->value];
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($buttonOrder !== null) {
            $body['button_order'] = $buttonOrder;
        }
        if ($clientId !== null) {
            $body['client_id'] = $clientId;
        }
        if ($clientSecret !== null) {
            $body['client_secret'] = $clientSecret;
        }
        if ($issuer !== null) {
            $body['issuer'] = $issuer;
        }
        if ($tenantId !== null) {
            $body['tenant_id'] = $tenantId;
        }
        if ($teamId !== null) {
            $body['team_id'] = $teamId;
        }
        if ($keyId !== null) {
            $body['key_id'] = $keyId;
        }
        if ($privateKey !== null) {
            $body['private_key'] = $privateKey;
        }
        if ($metadataUrl !== null) {
            $body['metadata_url'] = $metadataUrl;
        }
        if ($clientSecretExpiresOn !== null) {
            $body['client_secret_expires_on'] = $clientSecretExpiresOn;
        }
        return $this->sendForNewId(
            requestType: CurlRequestType::POST_JSON,
            path: "/sign_in_providers/profiles/{$providerProfileId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
    }

    /** Show a sign-in provider profile's required configuration fields and setup guidance. */
    public function get(int $providerProfileId): ExternalProviderProfileRecord|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::GET,
            path: "/sign_in_providers/profiles/{$providerProfileId}",
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : ExternalProviderProfileRecord::fromAnswer(answer: $answer);
    }
}
