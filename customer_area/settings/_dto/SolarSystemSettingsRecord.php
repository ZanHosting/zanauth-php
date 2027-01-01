<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\settings\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\DomainLine;
use ZanHosting\ZanAuth\customer_area\_dto\FormChoice;
use ZanHosting\ZanAuth\customer_area\_enum\Language;
use ZanHosting\ZanAuth\customer_area\_enum\TokenSigningAlgorithm;
use ZanHosting\ZanAuth\customer_area\_enum\UsernameEmailRule;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthSettings::get()` answers (`SolarSystemSettingsPage` in the API document). */
final readonly class SolarSystemSettingsRecord
{
    /**
     * @internal
     *
     * @param list<TokenSigningAlgorithm|int> $tokenSigningAlgosOffered
     * @param list<TokenSigningAlgorithm|int> $tokenSigningAlgosByDay
     * @param list<TokenSigningAlgorithm|int> $tokenSigningAlgosAccepted
     * @param list<SignUpFieldLine> $signUpFields
     * @param list<DomainLine> $domains
     * @param list<FormChoice> $roleChoices
     * @param list<Language|int> $hostedPageLanguages
     * @param list<Language|int> $hostedPageLanguagesOffered
     */
    public function __construct(
        /** The name of the galaxy the solar system belongs to, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy the solar system belongs to. */
        public int $galaxyId,
        /** The solar system's ID. */
        public int $solarSystemId,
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
         * Whether the solar system's ZanAuth plan lets it remove the "Powered by ZanAuth" credit. ZanAuth's
         * Free plan always shows it.
         */
        public bool $mayHidePoweredByZanauth,
        /**
         * This field contains the signing algorithm chosen for the solar system's tokens across all of its
         * planets. Possible values are EdDSA, ES384, RS256, ML-DSA-44, ML-DSA-65, and ML-DSA-87.
         */
        public TokenSigningAlgorithm|int $tokenSigningAlgo,
        /** This field lists the signing algorithms that the solar system can currently choose from. */
        public array $tokenSigningAlgosOffered,
        /**
         * This field contains the algorithm used to sign the solar system's tokens today. After a change, this
         * value remains the previous algorithm until the change takes effect at midnight UTC, one to two days
         * later.
         */
        public TokenSigningAlgorithm|int $tokenSigningAlgoToday,
        /**
         * This field lists the algorithm used to sign the solar system's tokens for each UTC day, starting
         * with today and covering each day for which a signing key already exists. Starting the day after the
         * last entry, tokens are signed with the chosen algorithm, or with EdDSA while the chosen algorithm is
         * unavailable. The entries differ only while a change is taking effect.
         */
        public array $tokenSigningAlgosByDay,
        /**
         * This field contains the start of tomorrow (midnight UTC) as a Unix timestamp in seconds. The second
         * entry in tokenSigningAlgosByDay applies starting at this time, and each subsequent entry applies one
         * day after the previous one.
         */
        public int $tomorrowStartsAt,
        /**
         * This field lists the signing algorithms currently accepted for the solar system's tokens. It
         * contains two algorithms only while the solar system is changing from one algorithm to another.
         */
        public array $tokenSigningAlgosAccepted,
        /** Whether the solar system's sign-in settings allow an emailed code as a first step. */
        public bool $emailedCodesAllowed,
        /** Profile fields configured for sign-up, with one entry per field. */
        public array $signUpFields,
        /** The subdomains of ZanAuth's domain where the solar system's sign-in pages are served. */
        public array $domains,
        /**
         * Base ZanAuth domain under which each subdomain is hosted (the full hostname is the subdomain
         * followed by a dot and this domain).
         */
        public string $baseDomain,
        /**
         * The first 50 roles by name that can be the solar system's default role (roles that do not require a
         * target), each with its ID and name. When the default role is not among them, it is listed first. To
         * find the others, use POST roles/choices.
         */
        public array $roleChoices,
        /**
         * Whether your roles allow you to edit the solar system's settings, security, sign-up fields,
         * hostnames, sign-in providers, and Theme (settings:write).
         */
        public bool $mayWriteSettings,
        /** Whether your roles allow you to delete the solar system (solarSystems:delete on its galaxy). */
        public bool $mayDelete,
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
        /** The languages ZanAuth offers as choices for this solar system's sign-in, account, and consent pages. */
        public array $hostedPageLanguagesOffered,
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
         * Allowed username format: anything except an email address; anything, including an email address; or
         * only an email address.
         */
        public UsernameEmailRule|int|null $usernameEmailRule = null,
        /** Whether a user's email address must be verified. */
        public ?bool $emailMustBeVerified = null,
        /**
         * Whether the solar system has more than 50 roles that do not require a target. When it does,
         * roleChoices may not list them all.
         */
        public ?bool $morePlainRoles = null,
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
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            inviteOnly: AnswerValues::requiredFlag(value: $answer['invite_only'] ?? null),
            sendsToOtherSolarSystemsByEmailDomain: AnswerValues::requiredFlag(
                value: $answer['sends_to_other_solar_systems_by_email_domain'] ?? null,
            ),
            poweredByZanauthShown: AnswerValues::requiredFlag(value: $answer['powered_by_zanauth_shown'] ?? null),
            mayHidePoweredByZanauth: AnswerValues::requiredFlag(value: $answer['may_hide_powered_by_zanauth'] ?? null),
            tokenSigningAlgo: AnswerValues::intCase(
                enum: TokenSigningAlgorithm::class,
                value: $answer['token_signing_algo'] ?? null,
            ),
            tokenSigningAlgosOffered: array_map(
                static fn(mixed $entry): TokenSigningAlgorithm|int => AnswerValues::intCase(
                    enum: TokenSigningAlgorithm::class,
                    value: $entry,
                ),
                AnswerValues::requiredList(value: $answer['token_signing_algos_offered'] ?? null),
            ),
            tokenSigningAlgoToday: AnswerValues::intCase(
                enum: TokenSigningAlgorithm::class,
                value: $answer['token_signing_algo_today'] ?? null,
            ),
            tokenSigningAlgosByDay: array_map(
                static fn(mixed $entry): TokenSigningAlgorithm|int => AnswerValues::intCase(
                    enum: TokenSigningAlgorithm::class,
                    value: $entry,
                ),
                AnswerValues::requiredList(value: $answer['token_signing_algos_by_day'] ?? null),
            ),
            tomorrowStartsAt: AnswerValues::requiredNumber(value: $answer['tomorrow_starts_at'] ?? null),
            tokenSigningAlgosAccepted: array_map(
                static fn(mixed $entry): TokenSigningAlgorithm|int => AnswerValues::intCase(
                    enum: TokenSigningAlgorithm::class,
                    value: $entry,
                ),
                AnswerValues::requiredList(value: $answer['token_signing_algos_accepted'] ?? null),
            ),
            emailedCodesAllowed: AnswerValues::requiredFlag(value: $answer['emailed_codes_allowed'] ?? null),
            signUpFields: array_map(
                SignUpFieldLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['sign_up_fields'] ?? null)),
            ),
            domains: array_map(
                DomainLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['domains'] ?? null)),
            ),
            baseDomain: AnswerValues::requiredText(value: $answer['base_domain'] ?? null),
            roleChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['role_choices'] ?? null)),
            ),
            mayWriteSettings: AnswerValues::requiredFlag(value: $answer['may_write_settings'] ?? null),
            mayDelete: AnswerValues::requiredFlag(value: $answer['may_delete'] ?? null),
            expiryRemindersEmailed: AnswerValues::requiredFlag(value: $answer['expiry_reminders_emailed'] ?? null),
            hostedPageLanguages: array_map(static fn(mixed $entry): Language|int => AnswerValues::intCase(
                enum: Language::class,
                value: $entry,
            ), AnswerValues::requiredList(value: $answer['hosted_page_languages'] ?? null)),
            hostedPageLanguagesOffered: array_map(static fn(mixed $entry): Language|int => AnswerValues::intCase(
                enum: Language::class,
                value: $entry,
            ), AnswerValues::requiredList(value: $answer['hosted_page_languages_offered'] ?? null)),
            redirectUri: AnswerValues::text(value: $answer['redirect_uri'] ?? null),
            audUrnPart: AnswerValues::text(value: $answer['aud_urn_part'] ?? null),
            defaultRoleId: AnswerValues::id(value: $answer['default_role_id'] ?? null),
            usernameEmailRule: isset($answer['username_email_option'])
                ? AnswerValues::intCase(enum: UsernameEmailRule::class, value: $answer['username_email_option'])
                : null,
            emailMustBeVerified: AnswerValues::flag(value: $answer['email_must_be_verified'] ?? null),
            morePlainRoles: AnswerValues::flag(value: $answer['more_plain_roles'] ?? null),
            expiryReminderEmailAddress: AnswerValues::text(value: $answer['expiry_reminder_email_address'] ?? null),
            expiryReminderEmailAddressConfirmed: AnswerValues::flag(
                value: $answer['expiry_reminder_email_address_confirmed'] ?? null,
            ),
        );
    }
}
