<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\security;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_enum\IpCheck;
use ZanHosting\ZanAuth\customer_area\_enum\PasswordStrength;
use ZanHosting\ZanAuth\customer_area\_enum\SignInMethod;
use ZanHosting\ZanAuth\customer_area\planets\security\_dto\PlanetSecurity;
use ZanHosting\ZanAuth\customer_area\planets\security\_dto\PlanetSecurityRecord;
use ZanHosting\ZanAuth\customer_area\planets\security\_enum\AppSecurityProfile;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_map;

/**
 * Every call of ZanAuth's API about the security of one solar system's planets. For what an app
 * usually needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthPlanetSecurity extends SolarSystemCalls
{
    /**
     * Apply a security profile to one app.
     *
     * @param AppSecurityProfile $profile Security profile to apply: follows the solar system's settings (clearing the app's overrides for sessions, IP check, sign-in and recovery methods, second step, password strength, and token lifetimes); is Standard, is Business, and is Strict. Choosing leaves `outsideAppsAllowed`, credential age limits, and external-app session limits unchanged.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function applyProfile(
        int $planetId,
        AppSecurityProfile $profile,
        ?string $idempotencyKey = null,
    ): PlanetSecurity|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/planets/{$planetId}/security/profile",
            body: ['profile' => $profile->value],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : PlanetSecurity::fromAnswer(answer: $answer);
    }

    /** Show the planet's security settings. */
    public function get(int $planetId): PlanetSecurityRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/planets/{$planetId}/security");
        return $answer instanceof CustomerAreaRefusal ? $answer : PlanetSecurityRecord::fromAnswer(answer: $answer);
    }

    /**
     * Update a planet's security settings, allowing stricter overrides than the solar system baseline.
     *
     * @param int|null $sessionMaxLength Maximum session duration in minutes, regardless of activity.
     * @param int|null $idleTimeout Ends a session after this many minutes of inactivity.
     * @param IpCheck|null $ipCheck Restricts a session to the IP address or network it started from.
     * @param list<SignInMethod>|null $firstStepMethods Sign-in methods allowed for the first authentication step. For machines and programs, a private key, client secret, or static key serves as their sole credential.
     * @param list<SignInMethod>|null $secondStepMethods Authentication methods allowed for the second step when required. A user-verified passkey satisfies both steps when allowed for both.
     * @param list<SignInMethod>|null $recoveryMethods Methods users can keep for account recovery. A recovery method stands in for a lost sign-in step, and the user must replace the lost method before continuing.
     * @param PasswordStrength|null $passwordStrength Minimum password strength required. Users with a weaker password must change it at their next sign-in.
     * @param int|null $passwordMaxAge Maximum age in minutes before a user must replace their password at next sign-in.
     * @param int|null $passkeyMaxAge Maximum age in minutes before a user must replace their passkey at next sign-in.
     * @param int|null $authenticatorCodeMaxAge Maximum age in minutes before a user must replace their authenticator app at next sign-in.
     * @param int|null $privateKeyMaxAge Maximum age in minutes before a program's private key is rejected.
     * @param int|null $clientSecretMaxAge Maximum age in minutes before a program's client secret is rejected.
     * @param int|null $staticKeyMaxAge Maximum age in minutes before a program's static key is rejected.
     * @param int|null $tokenLifetime How often apps renew access behind the scenes, in minutes.
     * @param bool|null $secondStepRequired Require two-step sign-in for every user. Users without a second method will be prompted to set one up at their next sign-in.
     * @param bool $outsideAppsAllowed Allow third-party apps, such as AI agents, to request access to act on a being's behalf.
     * @param int|null $satelliteMaxLength Maximum duration in minutes that an external app can stay connected.
     * @param int $satelliteIdleTimeout Disconnects an external app after this many minutes of inactivity.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function set(
        int $planetId,
        bool $outsideAppsAllowed,
        int $satelliteIdleTimeout,
        ?int $sessionMaxLength = null,
        ?int $idleTimeout = null,
        ?IpCheck $ipCheck = null,
        ?array $firstStepMethods = null,
        ?array $secondStepMethods = null,
        ?array $recoveryMethods = null,
        ?PasswordStrength $passwordStrength = null,
        ?int $passwordMaxAge = null,
        ?int $passkeyMaxAge = null,
        ?int $authenticatorCodeMaxAge = null,
        ?int $privateKeyMaxAge = null,
        ?int $clientSecretMaxAge = null,
        ?int $staticKeyMaxAge = null,
        ?int $tokenLifetime = null,
        ?bool $secondStepRequired = null,
        ?int $satelliteMaxLength = null,
        ?string $idempotencyKey = null,
    ): PlanetSecurity|CustomerAreaRefusal {
        $body = ['outside_apps_allowed' => $outsideAppsAllowed, 'satellite_idle_timeout' => $satelliteIdleTimeout];
        if ($sessionMaxLength !== null) {
            $body['session_max_length'] = $sessionMaxLength;
        }
        if ($idleTimeout !== null) {
            $body['idle_timeout'] = $idleTimeout;
        }
        if ($ipCheck !== null) {
            $body['ip_check'] = $ipCheck->value;
        }
        if ($firstStepMethods !== null) {
            $body['first_step_methods'] = array_map(
                static fn(SignInMethod $case): int => $case->value,
                $firstStepMethods,
            );
        }
        if ($secondStepMethods !== null) {
            $body['second_step_methods'] = array_map(
                static fn(SignInMethod $case): int => $case->value,
                $secondStepMethods,
            );
        }
        if ($recoveryMethods !== null) {
            $body['recovery_methods'] = array_map(static fn(SignInMethod $case): int => $case->value, $recoveryMethods);
        }
        if ($passwordStrength !== null) {
            $body['password_strength'] = $passwordStrength->value;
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
        if ($tokenLifetime !== null) {
            $body['token_lifetime'] = $tokenLifetime;
        }
        if ($secondStepRequired !== null) {
            $body['second_step_required'] = $secondStepRequired;
        }
        if ($satelliteMaxLength !== null) {
            $body['satellite_max_length'] = $satelliteMaxLength;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: "/planets/{$planetId}/security",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : PlanetSecurity::fromAnswer(answer: $answer);
    }
}
