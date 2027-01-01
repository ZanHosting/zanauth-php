<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\FormChoice;
use ZanHosting\ZanAuth\customer_area\_enum\BeingKind;
use ZanHosting\ZanAuth\customer_area\_enum\Language;
use ZanHosting\ZanAuth\customer_area\_enum\SignInMethod;
use ZanHosting\ZanAuth\customer_area\account\_enum\RoleInviteProof;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function is_array;

/** What `ZanAuthAccount::get()` answers (`AccountPage` in the API document). */
final readonly class AccountRecord
{
    /**
     * @internal
     *
     * @param list<FormChoice> $defaultMethodChoices
     * @param list<SignInMethod|int> $recoveryMethods
     * @param list<FormChoice> $recoveryMethodChoices
     * @param list<AccountEmail> $emails
     * @param list<AccountPasskey> $passkeys
     * @param list<AccountAuthenticatorCode> $authenticatorCodes
     * @param list<AccountExternalIdentity> $externalIdentities
     * @param list<AccountSatellite> $satellites
     * @param list<OpenRoleInvite> $roleInvites
     * @param list<AccountSignIn>|null $signIns
     */
    public function __construct(
        /** Whether the account has a password. */
        public bool $hasPassword,
        /**
         * Whether to offer signing out everywhere else; true only in the response to a password change when
         * other sign-ins remain active.
         */
        public bool $offerSignOutElsewhere,
        /**
         * Allowed values for defaultMethod: the sign-in method types configured on the account that are not
         * reserved for recovery only.
         */
        public array $defaultMethodChoices,
        /** Sign-in method types the user has reserved for recovery only. */
        public array $recoveryMethods,
        /**
         * Allowed values for recoveryMethods: the sign-in method types configured on the account that the
         * solar system allows for recovery.
         */
        public array $recoveryMethodChoices,
        /** Email addresses the user can sign in with using emailed verification codes. */
        public array $emails,
        /** The passkeys the user signs in with. */
        public array $passkeys,
        /** The authenticator apps the user signs in with. */
        public array $authenticatorCodes,
        /** Sign-in provider accounts linked to this account for sign-in. */
        public array $externalIdentities,
        /** The display name of the solar system the account is in. */
        public string $solarSystemName,
        /**
         * The user's own details, which apps they sign in to can be given, and whether their email address is
         * verified.
         */
        public AccountProfile $profile,
        /**
         * Whether the user signed in recently enough to make a sensitive change, such as changing their
         * username.
         */
        public bool $signedInRecently,
        /**
         * Where signing in again starts when a sensitive change needs a recent sign-in. It comes back to the
         * account page.
         */
        public string $signInAgainUrl,
        /** What the user says they are: a person (1), a machine (2) or an AI (3). */
        public BeingKind|int $kind,
        /**
         * The language the user chose, as a number from the Language enum, or null while the user's browser
         * decides.
         */
        public Language|int|null $language,
        /** The apps the user has authorized (satellites), newest first. */
        public array $satellites,
        /** Pending role invites waiting for the user to accept or decline. */
        public array $roleInvites,
        /**
         * Whether two-step sign-in is on, recovery codes are allowed with none remaining, and the account has
         * no spare sign-in method.
         */
        public bool $recoveryCodesNeeded,
        /** The sign-in method offered first on sign-in pages, or null if none is selected. */
        public SignInMethod|int|null $defaultMethod = null,
        /** Whether the person asks for two steps at their sign-ins. */
        public ?bool $twoStepsWanted = null,
        /** True when the solar system or an app requires two steps from the person; otherwise null. */
        public ?bool $twoStepsRequired = null,
        /** True where the person asks for two steps and has no way to prove a second one; else null. */
        public ?bool $twoStepsNeedAnotherWay = null,
        /** The user's username. */
        #[SensitiveParameter] public ?string $username = null,
        /**
         * A language the user asked to make their own, which the page offers to save, as a number from the
         * Language enum, or null when they asked for none.
         */
        public Language|int|null $proposedLanguage = null,
        /**
         * The time zone the user chose, as a name from the time zone database, or null while the user's
         * browser decides.
         */
        public ?string $timeZone = null,
        /** Active browser sign-ins for this account, ordered by most recently used first. */
        public ?array $signIns = null,
        /** Path to send a DELETE request to sign out every other browser. */
        public ?string $endOtherSignInsUrl = null,
        /**
         * What the person has to prove before they can accept the roles offered; null when nothing stands in
         * the way.
         */
        public RoleInviteProof|string|null $roleInviteProofOwed = null,
        /**
         * Display name of the app that linked to this page, if the link included the app and a valid redirect
         * URI.
         */
        public ?string $appName = null,
        /** URL for the back link to the referring app, built from the app's redirect URI and state parameter. */
        public ?string $backUrl = null,
        /** Number of remaining valid recovery codes, or null if recovery codes are not allowed. */
        public ?int $recoveryCodesLeft = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            hasPassword: AnswerValues::requiredFlag(value: $answer['has_password'] ?? null),
            offerSignOutElsewhere: AnswerValues::requiredFlag(value: $answer['offer_sign_out_elsewhere'] ?? null),
            defaultMethodChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(
                    value: $answer['default_method_choices'] ?? null,
                )),
            ),
            recoveryMethods: array_map(static fn(mixed $entry): SignInMethod|int => AnswerValues::intCase(
                enum: SignInMethod::class,
                value: $entry,
            ), AnswerValues::requiredList(value: $answer['recovery_methods'] ?? null)),
            recoveryMethodChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(
                    value: $answer['recovery_method_choices'] ?? null,
                )),
            ),
            emails: array_map(
                AccountEmail::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['emails'] ?? null)),
            ),
            passkeys: array_map(
                AccountPasskey::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['passkeys'] ?? null)),
            ),
            authenticatorCodes: array_map(
                AccountAuthenticatorCode::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['authenticator_codes'] ?? null)),
            ),
            externalIdentities: array_map(
                AccountExternalIdentity::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['external_identities'] ?? null)),
            ),
            solarSystemName: AnswerValues::requiredText(value: $answer['solar_system_name'] ?? null),
            profile: AccountProfile::fromAnswer(answer: AnswerValues::requiredArray(value: $answer['profile'] ?? null)),
            signedInRecently: AnswerValues::requiredFlag(value: $answer['signed_in_recently'] ?? null),
            signInAgainUrl: AnswerValues::requiredText(value: $answer['sign_in_again_url'] ?? null),
            kind: AnswerValues::intCase(enum: BeingKind::class, value: $answer['kind'] ?? null),
            language: isset($answer['language'])
                ? AnswerValues::intCase(enum: Language::class, value: $answer['language'])
                : null,
            satellites: array_map(
                AccountSatellite::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['satellites'] ?? null)),
            ),
            roleInvites: array_map(
                OpenRoleInvite::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['role_invites'] ?? null)),
            ),
            recoveryCodesNeeded: AnswerValues::requiredFlag(value: $answer['recovery_codes_needed'] ?? null),
            defaultMethod: isset($answer['default_method'])
                ? AnswerValues::intCase(enum: SignInMethod::class, value: $answer['default_method'])
                : null,
            twoStepsWanted: AnswerValues::flag(value: $answer['two_steps_wanted'] ?? null),
            twoStepsRequired: AnswerValues::flag(value: $answer['two_steps_required'] ?? null),
            twoStepsNeedAnotherWay: AnswerValues::flag(value: $answer['two_steps_need_another_way'] ?? null),
            username: AnswerValues::text(value: $answer['username'] ?? null),
            proposedLanguage: isset($answer['proposed_language'])
                ? AnswerValues::intCase(enum: Language::class, value: $answer['proposed_language'])
                : null,
            timeZone: AnswerValues::text(value: $answer['time_zone'] ?? null),
            signIns: is_array($answer['sign_ins'] ?? null)
                ? array_map(AccountSignIn::fromAnswer(...), AnswerValues::list(value: $answer['sign_ins']))
                : null,
            endOtherSignInsUrl: AnswerValues::text(value: $answer['end_other_sign_ins_url'] ?? null),
            roleInviteProofOwed: isset($answer['role_invite_proof_owed'])
                ? AnswerValues::stringCase(enum: RoleInviteProof::class, value: $answer['role_invite_proof_owed'])
                : null,
            appName: AnswerValues::text(value: $answer['app_name'] ?? null),
            backUrl: AnswerValues::text(value: $answer['back_url'] ?? null),
            recoveryCodesLeft: AnswerValues::number(value: $answer['recovery_codes_left'] ?? null),
        );
    }
}
