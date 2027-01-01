<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function is_array;

/** What `ZanAuthSignInProviders::getOverview()` answers (`ExternalProvidersPage` in the API document). */
final readonly class ExternalProvidersOverview
{
    /**
     * @internal
     *
     * @param list<ExternalProviderGroupSection> $groups
     * @param list<string> $callbackUrls
     */
    public function __construct(
        /** The name of the galaxy the solar system belongs to, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy the solar system belongs to. */
        public int $galaxyId,
        /** The ID of the solar system whose sign-in pages offer these sign-in providers. */
        public int $solarSystemId,
        /** Sign-in providers grouped with social connections first, followed by enterprise connections. */
        public array $groups,
        /**
         * The callback URLs where each provider redirects the browser after sign-in, one at each hostname the
         * solar system answers at (the redirect URIs configured in the provider's app).
         */
        public array $callbackUrls,
        /**
         * Whether your roles let you connect, update, and remove the solar system's sign-in providers
         * (settings:write).
         */
        public bool $mayWrite,
        /** Whether ZanAuth's own Microsoft Entra ID app is ready to connect. */
        public bool $canConnectMicrosoftEntra,
        /**
         * The ID of the Microsoft Entra profile an administrator can be asked to give admin consent for; empty
         * when there is none.
         */
        public ?int $microsoftEntraProviderProfileId,
        /** The name of that profile. */
        public ?string $microsoftEntraProviderProfileName,
        /** The connection through ZanAuth's own Microsoft Entra ID app, once there is one. */
        public ?ExternalProviderLine $microsoftEntraConnection,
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
            groups: array_map(
                ExternalProviderGroupSection::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['groups'] ?? null)),
            ),
            callbackUrls: AnswerValues::strings(value: AnswerValues::requiredArray(
                value: $answer['callback_urls'] ?? null,
            )),
            mayWrite: AnswerValues::requiredFlag(value: $answer['may_write'] ?? null),
            canConnectMicrosoftEntra: AnswerValues::requiredFlag(value: $answer['can_connect_microsoft_entra'] ?? null),
            microsoftEntraProviderProfileId: AnswerValues::id(
                value: $answer['microsoft_entra_provider_profile_id'] ?? null,
            ),
            microsoftEntraProviderProfileName: AnswerValues::text(
                value: $answer['microsoft_entra_provider_profile_name'] ?? null,
            ),
            microsoftEntraConnection: is_array($answer['microsoft_entra_connection'] ?? null)
                ? ExternalProviderLine::fromAnswer(answer: $answer['microsoft_entra_connection'])
                : null,
        );
    }
}
