<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\_dto;

use ZanHosting\ZanJwt\_enum\JwtClaim;
use function array_keys;
use function in_array;
use function is_array;
use function is_int;
use function is_string;
use function str_starts_with;
use function strlen;
use function substr;

/**
 * A verified ZanAuth access token (RFC 9068): who it is for, which app
 * it was issued to, the scopes the app was granted, when the person last
 * signed in (`auth_time`), and what the person may do in that app. `roles` and `permissions` are the person's roles
 * that require no target and what they grant. Roles given on a target
 * come as `za:roles:<target URI>` (the person's roles there) and
 * `za:permissions:<role>` (each such role's permissions, once), which
 * this reads into `targetRoles` and `rolePermissions`. Apps ask can(),
 * and list their targets of one kind with targets(), rather than reading
 * claims. A role held on a target reaches what is beneath it, so both ask
 * about one target or a chain of them: a thing, then what it is within,
 * nearest first.
 *
 * In a target type the app declared "looked up when many", a being that
 * holds roles on more than 20 targets of such target types has none of
 * them listed: the token says instead, as `za:held_beneath:<URI>`, the
 * nearest listed target above them (an empty URI when there is none)
 * and the target type codes beneath it where the being holds roles, which
 * this reads into `heldBeneath`. The `za:permissions:<role>` claims
 * still cover every role held. An app that finds heldBeneath() names a
 * thing's ancestor asks ZanAuth for the roles on the thing and what it
 * is within (ZanAuthCustomerArea::rolesOnTargets()) and maps their names
 * through rolePermissions, as can() does for listed roles.
 */
final readonly class AccessTokenClaims extends RegisteredClaims
{
    /**
     * The prefix ZanAuth's own claims carry.
     *
     * @internal
     */
    public const string CLAIM_PREFIX = 'za:';

    /**
     * A target's claim: its URI follows, the person's roles there are its value.
     *
     * @internal
     */
    public const string TARGET_ROLES_CLAIM_PREFIX = self::CLAIM_PREFIX . 'roles:';

    /**
     * A role's claim: its name follows, what it grants is its value.
     *
     * @internal
     */
    public const string ROLE_PERMISSIONS_CLAIM_PREFIX = self::CLAIM_PREFIX . 'permissions:';

    /**
     * The plans a target the being holds a role on holds now, bought by itself or by a target above it: its URI follows, its active plan codes are its value. A target it holds no role on has no such claim; ask the billing summary lookup (ZanAuthCustomerArea::targetBillingSummary()).
     *
     * @internal
     */
    public const string TARGET_PLANS_CLAIM_PREFIX = self::CLAIM_PREFIX . 'plans:';

    /**
     * A target the being holds roles beneath that the token does not list: its URI follows (empty when no listed target is above them), the target type codes beneath it where it holds them are its value.
     *
     * @internal
     */
    public const string HELD_BENEATH_CLAIM_PREFIX = self::CLAIM_PREFIX . 'held_beneath:';

    /**
     * The permissions the being holds in the app but did not allow the app that holds the token.
     *
     * @internal
     */
    public const string WITHHELD_PERMISSIONS_CLAIM = self::CLAIM_PREFIX . 'withheld_permissions';

    /**
     * True when the being is a throwaway demo sandbox visitor.
     *
     * @internal
     */
    public const string DEMO_CLAIM = self::CLAIM_PREFIX . 'demo';

    public ?string $sid;
    /**
     * When the person last proved who they are, in seconds since the epoch
     * (`auth_time`, OpenID Connect Core §2): kept as the sign-in set it
     * through every refresh, so an app can ask for a recent sign-in
     * before a sensitive change. Null in a token without one, such as an
     * app's own.
     */
    public ?int $auth_time;
    public ?string $client_id;
    public ?string $scope;
    /** @internal */
    public bool $isDemo;

    /** @var list<string> The roles that require no target. */
    public array $roles;

    /** @var list<string> resource:action, what those roles grant. */
    public array $permissions;

    /** @var list<string> What the being holds in the app but did not allow the app that holds the token: asking the being again can grant it. */
    public array $withheldPermissions;

    /** @var array<string, list<string>> Target URI to the roles held there. */
    public array $targetRoles;

    /** @var array<string, list<string>> Role to its permissions, for the roles held on targets. */
    public array $rolePermissions;

    /** @var array<string, list<string>> Target URI to the active plan codes covering it. */
    public array $targetPlans;

    /** @var array<string, list<string>> Target URI (empty for none) to the codes of the target types beneath it where the being holds roles the token does not list. */
    public array $heldBeneath;

    /** @param array<string, mixed> $claims Verified access token claims. */
    public function __construct(array $claims)
    {
        parent::__construct(claims: $claims);
        $this->sid = $claims[JwtClaim::SID->value] ?? null;
        $authTime = $claims[JwtClaim::AUTH_TIME->value] ?? null;
        $this->auth_time = is_int(value: $authTime) ? $authTime : null;
        $this->client_id = $claims[JwtClaim::CLIENT_ID->value] ?? null;
        $this->scope = $claims[JwtClaim::SCOPE->value] ?? null;
        $this->isDemo = ($claims[self::DEMO_CLAIM] ?? false) === true;
        $this->roles = self::strings(
            value: $claims[JwtClaim::ROLES->value] ?? [],
        );
        $this->permissions = self::strings(
            value: $claims[JwtClaim::ENTITLEMENTS->value] ?? [],
        );
        $this->withheldPermissions = self::strings(
            value: $claims[self::WITHHELD_PERMISSIONS_CLAIM] ?? [],
        );
        $targetRoles = [];
        $rolePermissions = [];
        $targetPlans = [];
        $heldBeneath = [];
        foreach ($claims as $name => $value) {
            $name = (string)$name;
            if (str_starts_with(
                haystack: $name,
                needle: self::TARGET_ROLES_CLAIM_PREFIX,
            )) {
                $targetUri = substr(
                    string: $name,
                    offset: strlen(string: self::TARGET_ROLES_CLAIM_PREFIX),
                );
                $targetRoles[$targetUri] = self::strings(value: $value);
            } elseif (str_starts_with(
                haystack: $name,
                needle: self::ROLE_PERMISSIONS_CLAIM_PREFIX,
            )) {
                $role = substr(
                    string: $name,
                    offset: strlen(
                        string: self::ROLE_PERMISSIONS_CLAIM_PREFIX,
                    ),
                );
                $rolePermissions[$role] = self::strings(value: $value);
            } elseif (str_starts_with(
                haystack: $name,
                needle: self::TARGET_PLANS_CLAIM_PREFIX,
            )) {
                $targetUri = substr(
                    string: $name,
                    offset: strlen(string: self::TARGET_PLANS_CLAIM_PREFIX),
                );
                $targetPlans[$targetUri] = self::strings(value: $value);
            } elseif (str_starts_with(
                haystack: $name,
                needle: self::HELD_BENEATH_CLAIM_PREFIX,
            )) {
                $targetUri = substr(
                    string: $name,
                    offset: strlen(string: self::HELD_BENEATH_CLAIM_PREFIX),
                );
                $heldBeneath[$targetUri] = self::strings(value: $value);
            }
        }
        $this->targetRoles = $targetRoles;
        $this->rolePermissions = $rolePermissions;
        $this->targetPlans = $targetPlans;
        $this->heldBeneath = $heldBeneath;
    }

    /**
     * When the token was issued, in seconds since the epoch (`iat`): for
     * a static key, the moment of the request it was introspected for,
     * since each request asks again.
     */
    public function issuedAt(): int
    {
        return $this->iat;
    }

    /**
     * The codes of the target types beneath a target where the being holds
     * roles this token does not list (`za:held_beneath:`); none when it
     * lists every role it holds there. The target is the nearest one
     * above them in a listed target type, such as an organization above
     * key rings and keys; the empty URI stands for none above them.
     *
     * @return list<string>
     */
    public function heldBeneath(string $targetUri): array
    {
        return $this->heldBeneath[$targetUri] ?? [];
    }

    /**
     * Whether the person may do this: through a role that requires no
     * target, or, given a target or a chain of them, through a role they
     * hold on any of them.
     *
     * @param string|list<string>|null $targetUri One target, or a thing and what it is within, nearest first.
     */
    public function can(
        string $permission,
        string|array|null $targetUri = null,
    ): bool {
        if (in_array(
            needle: $permission,
            haystack: $this->permissions,
            strict: true,
        )) {
            return true;
        }
        foreach ($this->rolesOn(targetUri: $targetUri ?? []) as $role) {
            if (in_array(
                needle: $permission,
                haystack: $this->rolePermissions[$role] ?? [],
                strict: true,
            )) {
                return true;
            }
        }
        return false;
    }

    /**
     * The URIs of the targets with a scheme (`galaxies` for
     * `galaxies:7342100000000900`) the person holds a role on.
     *
     * @return list<string>
     */
    public function targets(string $scheme): array
    {
        $targets = [];
        foreach ($this->targetRoles as $targetUri => $roles) {
            if (str_starts_with(haystack: $targetUri, needle: $scheme . ':')) {
                $targets[] = $targetUri;
            }
        }
        return $targets;
    }

    /**
     * The roles the person holds on one target, or on any of a chain of
     * them, each once.
     *
     * @param string|list<string> $targetUri One target, or a thing and what it is within, nearest first.
     *
     * @return list<string>
     */
    public function rolesOn(string|array $targetUri): array
    {
        if (is_string(value: $targetUri)) {
            return $this->targetRoles[$targetUri] ?? [];
        }
        $roles = [];
        foreach ($targetUri as $chainUri) {
            foreach ($this->targetRoles[$chainUri] ?? [] as $role) {
                $roles[$role] = true;
            }
        }
        return array_keys(array: $roles);
    }

    /**
     * The active plan codes covering one target, or any target in a chain of
     * them, each once. Only a target the being holds a role on itself
     * carries its plans in the token: any other answers none here.
     *
     * @param string|list<string> $targetUri One target, or a thing and what it is within, nearest first.
     *
     * @return list<string>
     */
    public function plansOn(string|array $targetUri): array
    {
        if (is_string(value: $targetUri)) {
            return $this->targetPlans[$targetUri] ?? [];
        }
        $plans = [];
        foreach ($targetUri as $chainUri) {
            foreach ($this->targetPlans[$chainUri] ?? [] as $code) {
                $plans[$code] = true;
            }
        }
        return array_keys(array: $plans);
    }

    /**
     * Whether a target (or any target in a chain of them) currently has an
     * active subscription covering it on `$planCode`.
     *
     * @param string|list<string> $targetUri One target, or a thing and what it is within, nearest first.
     */
    public function targetHasPlan(
        string|array $targetUri,
        string $planCode,
    ): bool {
        return in_array(
            needle: $planCode,
            haystack: $this->plansOn(targetUri: $targetUri),
            strict: true,
        );
    }

    /** @return list<string> */
    private static function strings(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }
        $strings = [];
        foreach ($value as $entry) {
            if (is_string($entry)) {
                $strings[] = $entry;
            }
        }
        return $strings;
    }
}
