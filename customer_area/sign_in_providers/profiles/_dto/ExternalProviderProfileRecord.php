<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\profiles\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto\ExternalProviderFieldLine;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_enum\SignInButtonDesign;
use function array_map;
use function is_array;

/**
 * What `ZanAuthSignInProviderProfiles::get()` answers (`ExternalProviderProfilePage` in the API
 * document).
 */
final readonly class ExternalProviderProfileRecord
{
    /**
     * @internal
     *
     * @param list<string>|null $callbackUrls
     * @param list<ExternalProviderFieldLine> $fields
     */
    public function __construct(
        /** The name of the galaxy the solar system belongs to, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy the solar system belongs to. */
        public int $galaxyId,
        /** The ID of the solar system the provider is being connected to. */
        public int $solarSystemId,
        /** The profile's ID. */
        public int $providerProfileId,
        /** The name of the provider, such as Google. */
        public string $providerProfileName,
        /**
         * How the sign-in button is drawn for connections created from this profile: Theme, matching the
         * page's other buttons, or a provider's own button design with Google, Microsoft, Apple, or GitHub. A
         * provider's own design shows the provider's name, so no button text is requested.
         */
        public SignInButtonDesign|int $buttonDesign,
        /**
         * The callback URLs where the provider redirects users after sign-in, one at each hostname the solar
         * system answers at (the redirect URIs configured in the provider's app). Empty for a SAML provider,
         * which sends its response to the ACS URLs in the connection's metadata.
         */
        public ?array $callbackUrls,
        /** Whether your roles let you connect this provider (settings:write). */
        public bool $mayWrite,
        /**
         * The fields the provider's profile asks for, in order, each with its field name, label, and setup
         * guidance.
         */
        public array $fields,
        /**
         * Whether this provider is connected with an administrator's consent at Microsoft instead of with
         * fields to fill in. True for ZanAuth's own Microsoft Entra ID app once it is ready to connect.
         */
        public bool $connectsByAdminConsent,
        /** The URL where the provider's logo is served, or null if it has none. */
        public ?string $logoUrl = null,
        /**
         * Setup instructions to complete with the provider before filling in the fields, such as where to
         * create your app, or null if the profile has none.
         */
        public ?string $setupIntroduction = null,
        /**
         * The path to the provider's full setup guide, such as /docs/guides/sign-in-with-google, or null if
         * the profile has none.
         */
        public ?string $setupGuideUrl = null,
        /**
         * The link to the page of the solar system's connection through ZanAuth's own Microsoft Entra ID app,
         * or null if it has none.
         */
        public ?string $connectionPageUrl = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            providerProfileId: AnswerValues::requiredId(value: $answer['provider_profile_id'] ?? null),
            providerProfileName: AnswerValues::requiredText(value: $answer['provider_profile_name'] ?? null),
            buttonDesign: AnswerValues::intCase(
                enum: SignInButtonDesign::class,
                value: $answer['button_design'] ?? null,
            ),
            callbackUrls: is_array($answer['callback_urls'] ?? null)
                ? AnswerValues::strings(value: $answer['callback_urls'])
                : null,
            mayWrite: AnswerValues::requiredFlag(value: $answer['may_write'] ?? null),
            fields: array_map(
                ExternalProviderFieldLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['fields'] ?? null)),
            ),
            connectsByAdminConsent: AnswerValues::requiredFlag(value: $answer['connects_by_admin_consent'] ?? null),
            logoUrl: AnswerValues::text(value: $answer['logo_url'] ?? null),
            setupIntroduction: AnswerValues::text(value: $answer['setup_introduction'] ?? null),
            setupGuideUrl: AnswerValues::text(value: $answer['setup_guide_url'] ?? null),
            connectionPageUrl: AnswerValues::text(value: $answer['connection_page_url'] ?? null),
        );
    }
}
