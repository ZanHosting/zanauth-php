<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\roles\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\FormChoice;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthRoles::get()` answers (`RolePage` in the API document). */
final readonly class RoleRecord
{
    /**
     * @internal
     *
     * @param list<FormChoice> $planetChoices
     */
    public function __construct(
        /** The role's ID. */
        public int $roleId,
        /** The role's name, as it appears in tokens. */
        public string $name,
        /** Whether the role can only be assigned on a target. */
        public bool $requiresTarget,
        /** The name of the galaxy the solar system belongs to, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy the solar system belongs to. */
        public int $galaxyId,
        /** The ID of the solar system the role belongs to. */
        public int $solarSystemId,
        /**
         * The solar system's first planets by name, up to 50, whose permissions can be granted to the role,
         * each with an ID and name.
         */
        public array $planetChoices,
        /**
         * Whether the solar system has more planets than planetChoices lists. If it has, the page finds
         * planets by name, and the list of what the role grants is narrowed by resource name only.
         */
        public bool $morePlanets,
        /** Whether your roles let you rename and delete this role and change what it grants (rbac:write). */
        public bool $mayWrite,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            roleId: AnswerValues::requiredId(value: $answer['role_id'] ?? null),
            name: AnswerValues::requiredText(value: $answer['name'] ?? null),
            requiresTarget: AnswerValues::requiredFlag(value: $answer['requires_target'] ?? null),
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            planetChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['planet_choices'] ?? null)),
            ),
            morePlanets: AnswerValues::requiredFlag(value: $answer['more_planets'] ?? null),
            mayWrite: AnswerValues::requiredFlag(value: $answer['may_write'] ?? null),
        );
    }
}
