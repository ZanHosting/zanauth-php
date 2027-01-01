<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\_enum\SignUpPolicy;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_enum\SignInButtonDesign;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_enum\SignInButtonState;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_enum\ValidationStatus;

/** `ExternalProvidersOverview::$microsoftEntraConnection` (`ExternalProviderLine` in the API document). */
final readonly class ExternalProviderLine
{
    /** @internal */
    public function __construct(
        /** The connection's ID. */
        public int $connectionId,
        /** The ID of the profile the connection was made from. */
        public int $providerProfileId,
        /** The name of the provider the connection was made from, such as Google. */
        public string $providerProfileName,
        /**
         * How the connection's sign-in button is drawn, as configured by its profile: Theme, matching the
         * page's other buttons, or a provider's own button design with Google, Microsoft, Apple, or GitHub.
         */
        public SignInButtonDesign|int $buttonDesign,
        /**
         * The name shown for the connection. When the button uses the page's Theme, this is the name entered
         * for the connection; otherwise, it is the provider's name.
         */
        public string $shownName,
        /** Your company's name, for example. The button puts "Continue with" or "Sign in with" before it. */
        public string $displayName,
        /** Where the connection's button goes among the sign-in buttons, with lower numbers shown first. */
        public int $buttonOrder,
        /**
         * Whether this connection's button appears on sign-in pages: enabled or disabled. New connections
         * start disabled, can only be enabled after Check settings succeeds, and are automatically disabled if
         * updated settings fail validation.
         */
        public RecordStatus|int $status,
        /**
         * Whether signing in with this provider can create an account: follows the solar system's sign-up
         * setting, lets anyone create one, and lets in only people who already have an account.
         */
        public SignUpPolicy|int $signUpPolicy,
        /**
         * What Check settings found when it last ran: when it has not run yet, when it reached the provider
         * and read its settings, and when it failed.
         */
        public ValidationStatus|int $validationStatus,
        /** Display label for the connection's status, such as Enabled. */
        public string $statusLabel,
        /** Whether the connection is enabled. */
        public bool $offered,
        /** Display label for the last Check settings result, such as Provider found. */
        public string $validationLabel,
        /**
         * Whether the sign-in page shows the connection's button: on and shown, on, but not shown because its
         * last settings check failed, or off.
         */
        public SignInButtonState|int $signInState,
        /** Display label for signInState in the language of the request, such as On. */
        public string $signInLabel,
        /** The path of the connection's own page. */
        public string $pageUrl,
        /** True when the client secret ends within 7 days or has already ended. */
        public bool $clientSecretEndsSoonOrEnded,
        /** URL of the provider's logo, or null if none is set. */
        public ?string $logoUrl = null,
        /** Reason the last settings check failed, or null if it passed or has not been run. */
        public ?string $validationError = null,
        /** The client ID of your app at the provider, up to 255 characters. */
        public ?string $clientId = null,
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
         * When the client secret ends, as the page shows it, for example "Ends in 3 days". It is "No end date
         * given" when a client secret is stored without an end date, and null when the connection has no
         * client secret.
         */
        public ?string $clientSecretEndsLabel = null,
        /**
         * Whole days from today to the day the client secret ends, counted in UTC. 0 means it ends today and
         * -1 means it ended yesterday. Null if no end date is given.
         */
        public ?int $clientSecretDaysLeft = null,
        /**
         * Returned only after a change that saved a new client secret without its end date. The end date
         * stored for the previous secret was cleared, and this message asks for the new secret's end date.
         * Null otherwise.
         */
        public ?string $clientSecretEndDateNotice = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            connectionId: AnswerValues::requiredId(value: $answer['connection_id'] ?? null),
            providerProfileId: AnswerValues::requiredId(value: $answer['provider_profile_id'] ?? null),
            providerProfileName: AnswerValues::requiredText(value: $answer['provider_profile_name'] ?? null),
            buttonDesign: AnswerValues::intCase(
                enum: SignInButtonDesign::class,
                value: $answer['button_design'] ?? null,
            ),
            shownName: AnswerValues::requiredText(value: $answer['shown_name'] ?? null),
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
            buttonOrder: AnswerValues::requiredNumber(value: $answer['button_order'] ?? null),
            status: AnswerValues::intCase(enum: RecordStatus::class, value: $answer['status'] ?? null),
            signUpPolicy: AnswerValues::intCase(enum: SignUpPolicy::class, value: $answer['sign_up_policy'] ?? null),
            validationStatus: AnswerValues::intCase(
                enum: ValidationStatus::class,
                value: $answer['validation_status'] ?? null,
            ),
            statusLabel: AnswerValues::requiredText(value: $answer['status_label'] ?? null),
            offered: AnswerValues::requiredFlag(value: $answer['offered'] ?? null),
            validationLabel: AnswerValues::requiredText(value: $answer['validation_label'] ?? null),
            signInState: AnswerValues::intCase(enum: SignInButtonState::class, value: $answer['sign_in_state'] ?? null),
            signInLabel: AnswerValues::requiredText(value: $answer['sign_in_label'] ?? null),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
            clientSecretEndsSoonOrEnded: AnswerValues::requiredFlag(
                value: $answer['client_secret_ends_soon_or_ended'] ?? null,
            ),
            logoUrl: AnswerValues::text(value: $answer['logo_url'] ?? null),
            validationError: AnswerValues::text(value: $answer['validation_error'] ?? null),
            clientId: AnswerValues::text(value: $answer['client_id'] ?? null),
            issuer: AnswerValues::text(value: $answer['issuer'] ?? null),
            tenantId: AnswerValues::text(value: $answer['tenant_id'] ?? null),
            teamId: AnswerValues::text(value: $answer['team_id'] ?? null),
            keyId: AnswerValues::text(value: $answer['key_id'] ?? null),
            metadataUrl: AnswerValues::text(value: $answer['metadata_url'] ?? null),
            clientSecretExpiresOn: AnswerValues::text(value: $answer['client_secret_expires_on'] ?? null),
            clientSecretEndsLabel: AnswerValues::text(value: $answer['client_secret_ends_label'] ?? null),
            clientSecretDaysLeft: AnswerValues::number(value: $answer['client_secret_days_left'] ?? null),
            clientSecretEndDateNotice: AnswerValues::text(value: $answer['client_secret_end_date_notice'] ?? null),
        );
    }
}
