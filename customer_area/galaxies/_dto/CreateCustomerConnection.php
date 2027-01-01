<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_enum\SignUpPolicy;
use function array_filter;
use function get_object_vars;

/**
 * `$connection` of `ZanAuthGalaxies::createCustomerSolarSystem()` (`CreateCustomerConnectionBody` in
 * the API document).
 */
final readonly class CreateCustomerConnection
{
    public function __construct(
        /**
         * Whether signing in with this provider can create an account: 10 follows the solar system's sign-up
         * setting, 20 lets anyone create one, and 30 lets in only people who already have an account.
         */
        public SignUpPolicy $signUpPolicy,
        /** Your company's name, for example. The button puts "Continue with" or "Sign in with" before it. */
        public ?string $displayName = null,
        /** Where the connection's button goes among the sign-in buttons, with lower numbers shown first. */
        public ?int $buttonOrder = null,
        /** The client ID of your app at the provider, up to 255 characters. */
        public ?string $clientId = null,
        /**
         * Sent only to the provider and never shown again. If omitted or left blank during an update, the
         * previously saved secret is kept.
         */
        #[SensitiveParameter] public ?string $clientSecret = null,
        /**
         * Your provider's issuer URL, for profiles that require you to configure the issuer. For a SAML
         * provider, this stores the entity ID read from its metadata.
         */
        public ?string $issuer = null,
        /**
         * Your tenant ID at the provider, such as your Microsoft Entra directory ID or your Google Workspace
         * domain, up to 255 characters. Where the provider's profile checks it, only accounts in that
         * directory or domain can sign in.
         */
        public ?string $tenantId = null,
        /**
         * Your team ID at the provider, such as your Apple Developer team ID, up to 64 characters. ZanAuth
         * signs the client secret for each token request as this team.
         */
        public ?string $teamId = null,
        /**
         * ID of the private key created at the provider (such as an Apple key ID), up to 64 characters.
         * ZanAuth includes it in the signed client secret for each token request.
         */
        public ?string $keyId = null,
        /**
         * Used only to authenticate with the provider and never shown again. If omitted or left blank during
         * an update, the previously saved key is kept.
         */
        #[SensitiveParameter] public ?string $privateKey = null,
        /**
         * HTTPS URL of your SAML provider's metadata, refetched each time Check settings runs. Null if
         * metadata was uploaded as a file instead.
         */
        public ?string $metadataUrl = null,
        /**
         * The day your provider says this secret expires. The people who manage this solar system's settings
         * are reminded each day from 7 days before. Leave it empty if the secret does not expire.
         */
        public ?string $clientSecretExpiresOn = null,
        /**
         * Return an admin consent link the customer's IT administrator can use to give admin consent for the
         * connection.
         */
        public ?bool $adminConsentLink = null,
    ) {}

    /** Never the secrets it holds. */
    public function __debugInfo(): array
    {
        return (
            [
                'clientSecret' => $this->clientSecret === null ? null : '(hidden)',
                'privateKey' => $this->privateKey === null ? null : '(hidden)',
            ] + get_object_vars($this)
        );
    }

    /**
     * @internal
     *
     * @return array<string, mixed>
     */
    public function toRequest(): array
    {
        return array_filter(
            [
                'sign_up_policy' => $this->signUpPolicy->value,
                'display_name' => $this->displayName,
                'button_order' => $this->buttonOrder,
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'issuer' => $this->issuer,
                'tenant_id' => $this->tenantId,
                'team_id' => $this->teamId,
                'key_id' => $this->keyId,
                'private_key' => $this->privateKey,
                'metadata_url' => $this->metadataUrl,
                'client_secret_expires_on' => $this->clientSecretExpiresOn,
                'admin_consent_link' => $this->adminConsentLink,
            ],
            static fn(mixed $value): bool => $value !== null,
        );
    }
}
