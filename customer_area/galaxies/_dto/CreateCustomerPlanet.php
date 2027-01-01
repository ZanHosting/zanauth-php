<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\OAuthClientType;
use function array_filter;

/**
 * `$planet` of `ZanAuthGalaxies::createCustomerSolarSystem()` (`CreateCustomerPlanetBody` in the API
 * document).
 */
final readonly class CreateCustomerPlanet
{
    public function __construct(
        /** The name people see when they sign in to the app. */
        public string $displayName,
        /** Whether the app can keep a secret. It decides which redirect URIs it can register. */
        public OAuthClientType $clientType,
        /** Where ZanAuth may send people back after they sign in, one per line. */
        public string $redirectUris,
        /** Where ZanAuth may send people after they sign out, one per line. */
        public ?string $logoutRedirectUris = null,
    ) {}

    /**
     * @internal
     *
     * @return array<string, mixed>
     */
    public function toRequest(): array
    {
        return array_filter(
            [
                'display_name' => $this->displayName,
                'client_type' => $this->clientType->value,
                'redirect_uris' => $this->redirectUris,
                'logout_redirect_uris' => $this->logoutRedirectUris,
            ],
            static fn(mixed $value): bool => $value !== null,
        );
    }
}
