<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthTeam::get()` answers (`MemberPage` in the API document). */
final readonly class MemberRecord
{
    /**
     * @internal
     *
     * @param list<FormChoice> $roleChoices
     * @param list<int> $roleIds
     */
    public function __construct(
        /** The galaxy's name, for the page's breadcrumb trail. */
        public string $galaxyDisplayName,
        /** The ID of the galaxy this page belongs to. */
        public int $galaxyId,
        /** The team member's user ID. */
        public int $beingId,
        /** The roles a team member can have on this galaxy or solar system, each as an ID and a name. */
        public array $roleChoices,
        /** The IDs of the roles the team member currently has. */
        public array $roleIds,
        /** Whether this member is the only Admin. If so, they keep the Admin role until another member has it. */
        public bool $lastAdmin,
        /** The solar system's name for the page's breadcrumb trail, or null for a galaxy team member. */
        public ?string $solarSystemDisplayName = null,
        /** The ID of the solar system this page belongs to, or null for a galaxy team member. */
        public ?int $solarSystemId = null,
        /** The team member's username. */
        #[SensitiveParameter] public ?string $username = null,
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
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            beingId: AnswerValues::requiredId(value: $answer['being_id'] ?? null),
            roleChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['role_choices'] ?? null)),
            ),
            roleIds: AnswerValues::ids(value: AnswerValues::requiredArray(value: $answer['role_ids'] ?? null)),
            lastAdmin: AnswerValues::requiredFlag(value: $answer['last_admin'] ?? null),
            solarSystemDisplayName: AnswerValues::text(value: $answer['solar_system_display_name'] ?? null),
            solarSystemId: AnswerValues::id(value: $answer['solar_system_id'] ?? null),
            username: AnswerValues::text(value: $answer['username'] ?? null),
        );
    }
}
