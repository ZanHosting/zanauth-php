<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_enum\Language;
use ZanHosting\ZanAuth\customer_area\_enum\TokenSigningAlgorithm;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_enum\ReminderEmailOutcome;
use function array_map;

/** What `ZanAuthGalaxySolarSystems::update()` answers (`SolarSystemSettings` in the API document). */
final readonly class SolarSystemSettings
{
    /**
     * @internal
     *
     * @param list<Language|int> $hostedPageLanguages
     */
    public function __construct(
        /** The solar system's ID. */
        public int $solarSystemId,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $solarSystemDisplayName,
        /** Whether only invited people can sign up. */
        public bool $inviteOnly,
        /**
         * Whether a person who types a work email is sent to the solar system of yours that proved its domain
         * for a company sign-in.
         */
        public bool $sendsToOtherSolarSystemsByEmailDomain,
        /** Whether the sign-in pages show the "Powered by ZanAuth" credit. */
        public bool $poweredByZanauthShown,
        /**
         * This field contains the signing algorithm chosen for the solar system's tokens across all of its
         * planets. Possible values are EdDSA, ES384, RS256, ML-DSA-44, ML-DSA-65, and ML-DSA-87.
         */
        public TokenSigningAlgorithm|int $tokenSigningAlgo,
        /**
         * Whether ZanAuth emails reminders before this solar system's machine credentials, its people's own
         * keys and its sign-in providers' client secrets expire.
         */
        public bool $expiryRemindersEmailed,
        /**
         * The languages offered on this solar system's sign-in, account, and consent pages. An empty list
         * means every language ZanAuth offers.
         */
        public array $hostedPageLanguages,
        /**
         * Fallback URL where users are redirected after signing out if the request does not specify a planet's
         * allowed logout redirect URI, or null if none is set.
         */
        public ?string $redirectUri = null,
        /**
         * The solar system segment of the audience URN checked in the access token aud claim by its planets,
         * or null if not yet set.
         */
        public ?string $audUrnPart = null,
        /** The ID of the default role assigned to every user unless excluded, or null if none is set. */
        public ?int $defaultRoleId = null,
        /**
         * The address that gets a copy of every reminder sent to this solar system's managers, or null when
         * none is set.
         */
        #[SensitiveParameter] public ?string $expiryReminderEmailAddress = null,
        /**
         * Whether someone who reads the reminder address has confirmed it. Reminders go to it only once it is
         * confirmed.
         */
        public ?bool $expiryReminderEmailAddressConfirmed = null,
        /**
         * What happened to the email this save sent to confirm a new reminder address. It is null when the
         * save sent none.
         */
        public ReminderEmailOutcome|string|null $expiryReminderConfirmationEmail = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            inviteOnly: AnswerValues::requiredFlag(value: $answer['invite_only'] ?? null),
            sendsToOtherSolarSystemsByEmailDomain: AnswerValues::requiredFlag(
                value: $answer['sends_to_other_solar_systems_by_email_domain'] ?? null,
            ),
            poweredByZanauthShown: AnswerValues::requiredFlag(value: $answer['powered_by_zanauth_shown'] ?? null),
            tokenSigningAlgo: AnswerValues::intCase(
                enum: TokenSigningAlgorithm::class,
                value: $answer['token_signing_algo'] ?? null,
            ),
            expiryRemindersEmailed: AnswerValues::requiredFlag(value: $answer['expiry_reminders_emailed'] ?? null),
            hostedPageLanguages: array_map(static fn(mixed $entry): Language|int => AnswerValues::intCase(
                enum: Language::class,
                value: $entry,
            ), AnswerValues::requiredList(value: $answer['hosted_page_languages'] ?? null)),
            redirectUri: AnswerValues::text(value: $answer['redirect_uri'] ?? null),
            audUrnPart: AnswerValues::text(value: $answer['aud_urn_part'] ?? null),
            defaultRoleId: AnswerValues::id(value: $answer['default_role_id'] ?? null),
            expiryReminderEmailAddress: AnswerValues::text(value: $answer['expiry_reminder_email_address'] ?? null),
            expiryReminderEmailAddressConfirmed: AnswerValues::flag(
                value: $answer['expiry_reminder_email_address_confirmed'] ?? null,
            ),
            expiryReminderConfirmationEmail: isset($answer['expiry_reminder_confirmation_email'])
                ? AnswerValues::stringCase(
                    enum: ReminderEmailOutcome::class,
                    value: $answer['expiry_reminder_confirmation_email'],
                )
                : null,
        );
    }
}
