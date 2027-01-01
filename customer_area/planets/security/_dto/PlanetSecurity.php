<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\security\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\IpCheck;
use ZanHosting\ZanAuth\customer_area\_enum\PasswordStrength;
use ZanHosting\ZanAuth\customer_area\_enum\SignInMethod;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function is_array;

/**
 * What `ZanAuthPlanetSecurity::applyProfile()` answers (`PlanetSecurity` in the API document).
 * The planet's current security settings. A null value means the planet inherits the solar system's
 * setting. Durations are in minutes.
 */
final readonly class PlanetSecurity
{
    /**
     * @internal
     *
     * @param list<SignInMethod|int>|null $firstStepMethods
     * @param list<SignInMethod|int>|null $secondStepMethods
     * @param list<SignInMethod|int>|null $recoveryMethods
     */
    public function __construct(
        /** Allow third-party apps, such as AI agents, to request access to act on a being's behalf. */
        public bool $outsideAppsAllowed,
        /** Disconnects an external app after this many minutes of inactivity. */
        public int $satelliteIdleTimeout,
        /** Maximum session duration in minutes, regardless of activity. */
        public ?int $sessionMaxLength = null,
        /** Ends a session after this many minutes of inactivity. */
        public ?int $idleTimeout = null,
        /** Restricts a session to the IP address or network it started from. */
        public IpCheck|int|null $ipCheck = null,
        /**
         * Sign-in methods allowed for the first authentication step. For machines and programs, a private key,
         * client secret, or static key serves as their sole credential.
         */
        public ?array $firstStepMethods = null,
        /**
         * Authentication methods allowed for the second step when required. A user-verified passkey satisfies
         * both steps when allowed for both.
         */
        public ?array $secondStepMethods = null,
        /**
         * Methods users can keep for account recovery. A recovery method stands in for a lost sign-in step,
         * and the user must replace the lost method before continuing.
         */
        public ?array $recoveryMethods = null,
        /**
         * Minimum password strength required. Users with a weaker password must change it at their next
         * sign-in.
         */
        public PasswordStrength|int|null $passwordStrength = null,
        /** Maximum age in minutes before a user must replace their password at next sign-in. */
        public ?int $passwordMaxAge = null,
        /** Maximum age in minutes before a user must replace their passkey at next sign-in. */
        public ?int $passkeyMaxAge = null,
        /** Maximum age in minutes before a user must replace their authenticator app at next sign-in. */
        public ?int $authenticatorCodeMaxAge = null,
        /** Maximum age in minutes before a program's private key is rejected. */
        public ?int $privateKeyMaxAge = null,
        /** Maximum age in minutes before a program's client secret is rejected. */
        public ?int $clientSecretMaxAge = null,
        /** Maximum age in minutes before a program's static key is rejected. */
        public ?int $staticKeyMaxAge = null,
        /** How often apps renew access behind the scenes, in minutes. */
        public ?int $tokenLifetime = null,
        /**
         * Require two-step sign-in for every user. Users without a second method will be prompted to set one
         * up at their next sign-in.
         */
        public ?bool $secondStepRequired = null,
        /** Maximum duration in minutes that an external app can stay connected. */
        public ?int $satelliteMaxLength = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            outsideAppsAllowed: AnswerValues::requiredFlag(value: $answer['outside_apps_allowed'] ?? null),
            satelliteIdleTimeout: AnswerValues::requiredNumber(value: $answer['satellite_idle_timeout'] ?? null),
            sessionMaxLength: AnswerValues::number(value: $answer['session_max_length'] ?? null),
            idleTimeout: AnswerValues::number(value: $answer['idle_timeout'] ?? null),
            ipCheck: isset($answer['ip_check'])
                ? AnswerValues::intCase(enum: IpCheck::class, value: $answer['ip_check'])
                : null,
            firstStepMethods: is_array($answer['first_step_methods'] ?? null)
                ? array_map(static fn(mixed $entry): SignInMethod|int => AnswerValues::intCase(
                    enum: SignInMethod::class,
                    value: $entry,
                ), AnswerValues::requiredList(value: $answer['first_step_methods'])) : null,
            secondStepMethods: is_array($answer['second_step_methods'] ?? null)
                ? array_map(static fn(mixed $entry): SignInMethod|int => AnswerValues::intCase(
                    enum: SignInMethod::class,
                    value: $entry,
                ), AnswerValues::requiredList(value: $answer['second_step_methods'])) : null,
            recoveryMethods: is_array($answer['recovery_methods'] ?? null)
                ? array_map(static fn(mixed $entry): SignInMethod|int => AnswerValues::intCase(
                    enum: SignInMethod::class,
                    value: $entry,
                ), AnswerValues::requiredList(value: $answer['recovery_methods'])) : null,
            passwordStrength: isset($answer['password_strength'])
                ? AnswerValues::intCase(enum: PasswordStrength::class, value: $answer['password_strength'])
                : null,
            passwordMaxAge: AnswerValues::number(value: $answer['password_max_age'] ?? null),
            passkeyMaxAge: AnswerValues::number(value: $answer['passkey_max_age'] ?? null),
            authenticatorCodeMaxAge: AnswerValues::number(value: $answer['authenticator_code_max_age'] ?? null),
            privateKeyMaxAge: AnswerValues::number(value: $answer['private_key_max_age'] ?? null),
            clientSecretMaxAge: AnswerValues::number(value: $answer['client_secret_max_age'] ?? null),
            staticKeyMaxAge: AnswerValues::number(value: $answer['static_key_max_age'] ?? null),
            tokenLifetime: AnswerValues::number(value: $answer['token_lifetime'] ?? null),
            secondStepRequired: AnswerValues::flag(value: $answer['second_step_required'] ?? null),
            satelliteMaxLength: AnswerValues::number(value: $answer['satellite_max_length'] ?? null),
        );
    }
}
