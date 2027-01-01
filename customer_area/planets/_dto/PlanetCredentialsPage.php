<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\OAuthClientType;
use ZanHosting\ZanAuth\customer_area\_enum\TokenSigningAlgorithm;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\planets\_enum\OAuthScope;
use function array_map;
use function is_array;

/** What `ZanAuthPlanets::getCredentials()` answers (`PlanetCredentialsPage` in the API document). */
final readonly class PlanetCredentialsPage
{
    /**
     * @internal
     *
     * @param list<string> $apiUrlsInUse
     * @param list<TokenSigningAlgorithm|int> $tokenSigningAlgosAppsShouldAccept
     * @param list<OAuthScope|int>|null $scopes
     */
    public function __construct(
        /** The planet's ID, which is also its client_id. */
        public int $planetId,
        /** The planet's name, which users see when they sign in. */
        public string $planetDisplayName,
        /**
         * The kind of OAuth client: confidential (a server that can keep a secret) or public (a browser or
         * mobile app that relies on PKCE alone).
         */
        public OAuthClientType|int $clientType,
        /** Display label for the OAuth client type. */
        public string $clientTypeLabel,
        /** Whether the planet authenticates with a client secret. This is true for a confidential planet. */
        public bool $takesClientSecret,
        /**
         * Whether every sign-in to the planet must send a PKCE challenge (S256). This is always true for a
         * public planet. A confidential planet can turn it off, and any challenge it sends is still checked.
         * With it off, a sign-in that sends no challenge must ask for the openid scope and send a nonce.
         */
        public bool $pkceRequired,
        /**
         * Whether each person must consent to this app and choose its permissions before it acts for them, and
         * can revoke it on their account page.
         */
        public bool $personConsentRequired,
        /** The URIs a sign-in can return to, one per line. */
        public string $redirectUris,
        /** The URIs users can return to after signing out, one per line. */
        public string $logoutRedirectUris,
        /** Whether the planet currently has a client secret. */
        public bool $hasClientSecret,
        /**
         * HTTPS URLs the planet serves as a resource, one per line. Token requests can pass any listed URL, or
         * any address below it, in the resource parameter. If empty, the planet's redirect URI origins are
         * used instead (see apiUrlsInUse).
         */
        public string $apiUrls,
        /**
         * API URLs that identify this planet in a token request's resource parameter (in addition to its
         * audience). Uses the configured API URLs, or if none are set, the unique HTTPS redirect URI origins
         * not shared by another planet in the solar system. Any address below a listed URL also matches.
         */
        public array $apiUrlsInUse,
        /** Whether apiUrlsInUse is derived from the planet's redirect URIs because no API URLs are configured. */
        public bool $apiUrlsFromRedirectUris,
        /** The galaxy's name, used in the breadcrumb trail. */
        public string $galaxyDisplayName,
        /** The solar system's name, used in the breadcrumb trail. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy this page belongs to. */
        public int $galaxyId,
        /** The ID of the solar system this page belongs to. */
        public int $solarSystemId,
        /** Whether your roles let you issue the planet a new secret (planets:write). */
        public bool $mayWrite,
        /** The app's issuer URL, at its solar system's first sign-in hostname. */
        public string $issuerUrl,
        /** The address of the OpenID Connect discovery document at that issuer. */
        public string $discoveryUrl,
        /**
         * This field lists every signing algorithm an app should accept for the solar system's tokens now. It
         * contains more than one only while the solar system is changing from one algorithm to another.
         */
        public array $tokenSigningAlgosAppsShouldAccept,
        /**
         * The planet's part of the audience URN that it checks in an access token's aud claim, or null until
         * you set it.
         */
        public ?string $audUrnPart = null,
        /**
         * The aud claim of the planet's access tokens, in the form urn:<solar system ID>:<solar system's
         * part>:<planet's part>. It is null until both parts are set.
         */
        public ?string $audience = null,
        /**
         * URL on the planet that starts a sign-in flow, used as the destination for invites. Null when the
         * planet does not accept invites.
         */
        public ?string $initiateLoginUri = null,
        /** The scopes the planet can request: openid, profile, email, address, phone, offline_access. */
        public ?array $scopes = null,
        /**
         * A URL that starts a sign-in to the app and returns to its first callback address, or null if it has
         * none.
         */
        public ?string $trySignInUrl = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            planetId: AnswerValues::requiredId(value: $answer['planet_id'] ?? null),
            planetDisplayName: AnswerValues::requiredText(value: $answer['planet_display_name'] ?? null),
            clientType: AnswerValues::intCase(enum: OAuthClientType::class, value: $answer['client_type'] ?? null),
            clientTypeLabel: AnswerValues::requiredText(value: $answer['client_type_label'] ?? null),
            takesClientSecret: AnswerValues::requiredFlag(value: $answer['takes_client_secret'] ?? null),
            pkceRequired: AnswerValues::requiredFlag(value: $answer['pkce_required'] ?? null),
            personConsentRequired: AnswerValues::requiredFlag(value: $answer['person_consent_required'] ?? null),
            redirectUris: AnswerValues::requiredText(value: $answer['redirect_uris'] ?? null),
            logoutRedirectUris: AnswerValues::requiredText(value: $answer['logout_redirect_uris'] ?? null),
            hasClientSecret: AnswerValues::requiredFlag(value: $answer['has_client_secret'] ?? null),
            apiUrls: AnswerValues::requiredText(value: $answer['api_urls'] ?? null),
            apiUrlsInUse: AnswerValues::strings(value: AnswerValues::requiredArray(
                value: $answer['api_urls_in_use'] ?? null,
            )),
            apiUrlsFromRedirectUris: AnswerValues::requiredFlag(value: $answer['api_urls_from_redirect_uris'] ?? null),
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            mayWrite: AnswerValues::requiredFlag(value: $answer['may_write'] ?? null),
            issuerUrl: AnswerValues::requiredText(value: $answer['issuer_url'] ?? null),
            discoveryUrl: AnswerValues::requiredText(value: $answer['discovery_url'] ?? null),
            tokenSigningAlgosAppsShouldAccept: array_map(
                static fn(mixed $entry): TokenSigningAlgorithm|int => AnswerValues::intCase(
                    enum: TokenSigningAlgorithm::class,
                    value: $entry,
                ),
                AnswerValues::requiredList(value: $answer['token_signing_algos_apps_should_accept'] ?? null),
            ),
            audUrnPart: AnswerValues::text(value: $answer['aud_urn_part'] ?? null),
            audience: AnswerValues::text(value: $answer['audience'] ?? null),
            initiateLoginUri: AnswerValues::text(value: $answer['initiate_login_uri'] ?? null),
            scopes: is_array($answer['scopes'] ?? null)
                ? array_map(static fn(mixed $entry): OAuthScope|int => AnswerValues::intCase(
                    enum: OAuthScope::class,
                    value: $entry,
                ), AnswerValues::requiredList(value: $answer['scopes'])) : null,
            trySignInUrl: AnswerValues::text(value: $answer['try_sign_in_url'] ?? null),
        );
    }
}
