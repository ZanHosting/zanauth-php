<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\security;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\SolarSystemSecurity;
use ZanHosting\ZanAuth\customer_area\_enum\IpCheck;
use ZanHosting\ZanAuth\customer_area\_enum\PasswordStrength;
use ZanHosting\ZanAuth\customer_area\_enum\SignInMethod;
use ZanHosting\ZanAuth\customer_area\security\_dto\SolarSystemSecurityRecord;
use ZanHosting\ZanAuth\customer_area\security\_enum\SecurityProfile;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_map;

/**
 * Every call of ZanAuth's API about one solar system's security. For what an app usually needs, take
 * ZanAuthCustomerArea.
 */
final readonly class ZanAuthSecurity extends SolarSystemCalls
{
    /**
     * Apply a security profile to set all security settings at once.
     *
     * @param SecurityProfile $profile Updates every security setting at once. Planets inherit the new values unless they use stricter overrides.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function applyProfile(
        SecurityProfile $profile,
        ?string $idempotencyKey = null,
    ): SolarSystemSecurity|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/security/profile',
            body: ['profile' => $profile->value],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SolarSystemSecurity::fromAnswer(answer: $answer);
    }

    /** Show the solar system's security settings. */
    public function get(): SolarSystemSecurityRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/security');
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : SolarSystemSecurityRecord::fromAnswer(answer: $answer);
    }

    /**
     * Update the solar system's baseline security settings, which set the minimum for all its planets.
     *
     * @param bool $singleSignOn Share one sign-in and sign-out across all planets in this solar system.
     * @param int $inviteLifetime How long an invite can be used, in minutes.
     * @param int $sensitiveActionSignInMaxAgeMinutes How long ago, in minutes, a person may have last signed in to make a sensitive change on their account page, such as changing their username. If it was longer ago, they're asked to sign in again first.
     * @param int|null $sessionMaxLength How long a sign-in session can last, even while active, in minutes.
     * @param int $idleTimeout Ends an inactive sign-in session after this many minutes.
     * @param IpCheck $ipCheck Restricts a sign-in session to the network or IP address it started from.
     * @param list<SignInMethod> $firstStepMethods Sign-in methods allowed for the first step. For programs, a private key, client secret, or static key is the only step required.
     * @param list<SignInMethod> $secondStepMethods Sign-in methods allowed for the second step when required. A passkey with user verification satisfies both steps when allowed for both.
     * @param list<SignInMethod> $recoveryMethods Recovery methods a person can use to regain access. Using one replaces the lost step, and they must set up a new method before continuing.
     * @param PasswordStrength $passwordStrength Minimum password strength required. Users with a weaker password must change it on their next sign-in.
     * @param int|null $passwordMaxAge Maximum age in minutes. Older passwords must be replaced at the next sign-in.
     * @param int|null $passkeyMaxAge Maximum age in minutes. Older passkeys must be replaced at the next sign-in.
     * @param int|null $authenticatorCodeMaxAge Maximum age in minutes. Older authenticators must be replaced at the next sign-in.
     * @param int|null $privateKeyMaxAge Maximum age in minutes. Older program private keys are rejected.
     * @param int|null $clientSecretMaxAge Maximum age in minutes. Older program client secrets are rejected.
     * @param int|null $staticKeyMaxAge Maximum age in minutes. Older program static keys are rejected.
     * @param int $tokenLifetime How long access tokens last before apps renew them, in minutes. Individual machines can set their own lifetime (up to an hour) on their page to override this.
     * @param bool $secondStepRequired Require every person to sign in with two steps. Anyone without a second method will be prompted to set one up on their next sign-in.
     * @param bool $recoveryLinksAllowed Allow admins to generate a one-time link to help a user regain access if they have lost all sign-in methods.
     * @param bool $recoveryMethodRequired Require every person to keep a backup sign-in method or recovery codes. The "continue without" option is not offered.
     * @param bool $passkeyUserVerificationRequired Require a person's device to ask for their fingerprint, face, PIN or screen lock when a passkey is created and each time it is used to sign in. Passkeys created or used without user verification, such as those on a security key without a PIN, are refused. People who rely on one of these passkeys, as their only way to sign in or as their only second step, cannot sign in until they set a PIN on their security key or use a recovery method. When this setting is off, those passkeys are accepted and count as one sign-in step.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function set(
        bool $singleSignOn,
        int $inviteLifetime,
        int $sensitiveActionSignInMaxAgeMinutes,
        int $idleTimeout,
        IpCheck $ipCheck,
        array $firstStepMethods,
        array $secondStepMethods,
        array $recoveryMethods,
        PasswordStrength $passwordStrength,
        int $tokenLifetime,
        bool $secondStepRequired,
        bool $recoveryLinksAllowed,
        bool $recoveryMethodRequired,
        bool $passkeyUserVerificationRequired,
        ?int $sessionMaxLength = null,
        ?int $passwordMaxAge = null,
        ?int $passkeyMaxAge = null,
        ?int $authenticatorCodeMaxAge = null,
        ?int $privateKeyMaxAge = null,
        ?int $clientSecretMaxAge = null,
        ?int $staticKeyMaxAge = null,
        ?string $idempotencyKey = null,
    ): SolarSystemSecurity|CustomerAreaRefusal {
        $body = [
            'single_sign_on' => $singleSignOn,
            'invite_lifetime' => $inviteLifetime,
            'sensitive_action_sign_in_max_age_minutes' => $sensitiveActionSignInMaxAgeMinutes,
            'idle_timeout' => $idleTimeout,
            'ip_check' => $ipCheck->value,
            'first_step_methods' => array_map(static fn(SignInMethod $case): int => $case->value, $firstStepMethods),
            'second_step_methods' => array_map(static fn(SignInMethod $case): int => $case->value, $secondStepMethods),
            'recovery_methods' => array_map(static fn(SignInMethod $case): int => $case->value, $recoveryMethods),
            'password_strength' => $passwordStrength->value,
            'token_lifetime' => $tokenLifetime,
            'second_step_required' => $secondStepRequired,
            'recovery_links_allowed' => $recoveryLinksAllowed,
            'recovery_method_required' => $recoveryMethodRequired,
            'passkey_user_verification_required' => $passkeyUserVerificationRequired,
        ];
        if ($sessionMaxLength !== null) {
            $body['session_max_length'] = $sessionMaxLength;
        }
        if ($passwordMaxAge !== null) {
            $body['password_max_age'] = $passwordMaxAge;
        }
        if ($passkeyMaxAge !== null) {
            $body['passkey_max_age'] = $passkeyMaxAge;
        }
        if ($authenticatorCodeMaxAge !== null) {
            $body['authenticator_code_max_age'] = $authenticatorCodeMaxAge;
        }
        if ($privateKeyMaxAge !== null) {
            $body['private_key_max_age'] = $privateKeyMaxAge;
        }
        if ($clientSecretMaxAge !== null) {
            $body['client_secret_max_age'] = $clientSecretMaxAge;
        }
        if ($staticKeyMaxAge !== null) {
            $body['static_key_max_age'] = $staticKeyMaxAge;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: '/security',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SolarSystemSecurity::fromAnswer(answer: $answer);
    }
}
