<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\IpCheck;
use ZanHosting\ZanAuth\customer_area\_enum\PasswordStrength;
use ZanHosting\ZanAuth\customer_area\_enum\SignInMethod;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/**
 * `PlanetSecurityRecord::$solarSystemSecurity` (`SolarSystemSecurity` in the API document).
 * The solar system's current security settings, which set the minimum for its planets (apps). A planet
 * can only make them stricter. Durations are in minutes, and null means no limit.
 */
final readonly class SolarSystemSecurity
{
    /**
     * @internal
     *
     * @param list<SignInMethod|int> $firstStepMethods
     * @param list<SignInMethod|int> $secondStepMethods
     * @param list<SignInMethod|int> $recoveryMethods
     */
    public function __construct(
        /** Share one sign-in and sign-out across all planets in this solar system. */
        public bool $singleSignOn,
        /** How long an invite can be used, in minutes. */
        public int $inviteLifetime,
        /**
         * How long ago, in minutes, a person may have last signed in to make a sensitive change on their
         * account page, such as changing their username. If it was longer ago, they're asked to sign in again
         * first.
         */
        public int $sensitiveActionSignInMaxAgeMinutes,
        /** Ends an inactive sign-in session after this many minutes. */
        public int $idleTimeout,
        /** Restricts a sign-in session to the network or IP address it started from. */
        public IpCheck|int $ipCheck,
        /**
         * Sign-in methods allowed for the first step. For programs, a private key, client secret, or static
         * key is the only step required.
         */
        public array $firstStepMethods,
        /**
         * Sign-in methods allowed for the second step when required. A passkey with user verification
         * satisfies both steps when allowed for both.
         */
        public array $secondStepMethods,
        /**
         * Recovery methods a person can use to regain access. Using one replaces the lost step, and they must
         * set up a new method before continuing.
         */
        public array $recoveryMethods,
        /**
         * Minimum password strength required. Users with a weaker password must change it on their next
         * sign-in.
         */
        public PasswordStrength|int $passwordStrength,
        /**
         * How long access tokens last before apps renew them, in minutes. Individual machines can set their
         * own lifetime (up to an hour) on their page to override this.
         */
        public int $tokenLifetime,
        /**
         * Require every person to sign in with two steps. Anyone without a second method will be prompted to
         * set one up on their next sign-in.
         */
        public bool $secondStepRequired,
        /**
         * Allow admins to generate a one-time link to help a user regain access if they have lost all sign-in
         * methods.
         */
        public bool $recoveryLinksAllowed,
        /**
         * Require every person to keep a backup sign-in method or recovery codes. The "continue without"
         * option is not offered.
         */
        public bool $recoveryMethodRequired,
        /**
         * Require a person's device to ask for their fingerprint, face, PIN or screen lock when a passkey is
         * created and each time it is used to sign in. Passkeys created or used without user verification,
         * such as those on a security key without a PIN, are refused. People who rely on one of these
         * passkeys, as their only way to sign in or as their only second step, cannot sign in until they set a
         * PIN on their security key or use a recovery method. When this setting is off, those passkeys are
         * accepted and count as one sign-in step.
         */
        public bool $passkeyUserVerificationRequired,
        /** How long a sign-in session can last, even while active, in minutes. */
        public ?int $sessionMaxLength = null,
        /** Maximum age in minutes. Older passwords must be replaced at the next sign-in. */
        public ?int $passwordMaxAge = null,
        /** Maximum age in minutes. Older passkeys must be replaced at the next sign-in. */
        public ?int $passkeyMaxAge = null,
        /** Maximum age in minutes. Older authenticators must be replaced at the next sign-in. */
        public ?int $authenticatorCodeMaxAge = null,
        /** Maximum age in minutes. Older program private keys are rejected. */
        public ?int $privateKeyMaxAge = null,
        /** Maximum age in minutes. Older program client secrets are rejected. */
        public ?int $clientSecretMaxAge = null,
        /** Maximum age in minutes. Older program static keys are rejected. */
        public ?int $staticKeyMaxAge = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            singleSignOn: AnswerValues::requiredFlag(value: $answer['single_sign_on'] ?? null),
            inviteLifetime: AnswerValues::requiredNumber(value: $answer['invite_lifetime'] ?? null),
            sensitiveActionSignInMaxAgeMinutes: AnswerValues::requiredNumber(
                value: $answer['sensitive_action_sign_in_max_age_minutes'] ?? null,
            ),
            idleTimeout: AnswerValues::requiredNumber(value: $answer['idle_timeout'] ?? null),
            ipCheck: AnswerValues::intCase(enum: IpCheck::class, value: $answer['ip_check'] ?? null),
            firstStepMethods: array_map(static fn(mixed $entry): SignInMethod|int => AnswerValues::intCase(
                enum: SignInMethod::class,
                value: $entry,
            ), AnswerValues::requiredList(value: $answer['first_step_methods'] ?? null)),
            secondStepMethods: array_map(static fn(mixed $entry): SignInMethod|int => AnswerValues::intCase(
                enum: SignInMethod::class,
                value: $entry,
            ), AnswerValues::requiredList(value: $answer['second_step_methods'] ?? null)),
            recoveryMethods: array_map(static fn(mixed $entry): SignInMethod|int => AnswerValues::intCase(
                enum: SignInMethod::class,
                value: $entry,
            ), AnswerValues::requiredList(value: $answer['recovery_methods'] ?? null)),
            passwordStrength: AnswerValues::intCase(
                enum: PasswordStrength::class,
                value: $answer['password_strength'] ?? null,
            ),
            tokenLifetime: AnswerValues::requiredNumber(value: $answer['token_lifetime'] ?? null),
            secondStepRequired: AnswerValues::requiredFlag(value: $answer['second_step_required'] ?? null),
            recoveryLinksAllowed: AnswerValues::requiredFlag(value: $answer['recovery_links_allowed'] ?? null),
            recoveryMethodRequired: AnswerValues::requiredFlag(value: $answer['recovery_method_required'] ?? null),
            passkeyUserVerificationRequired: AnswerValues::requiredFlag(
                value: $answer['passkey_user_verification_required'] ?? null,
            ),
            sessionMaxLength: AnswerValues::number(value: $answer['session_max_length'] ?? null),
            passwordMaxAge: AnswerValues::number(value: $answer['password_max_age'] ?? null),
            passkeyMaxAge: AnswerValues::number(value: $answer['passkey_max_age'] ?? null),
            authenticatorCodeMaxAge: AnswerValues::number(value: $answer['authenticator_code_max_age'] ?? null),
            privateKeyMaxAge: AnswerValues::number(value: $answer['private_key_max_age'] ?? null),
            clientSecretMaxAge: AnswerValues::number(value: $answer['client_secret_max_age'] ?? null),
            staticKeyMaxAge: AnswerValues::number(value: $answer['static_key_max_age'] ?? null),
        );
    }
}
