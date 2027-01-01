<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\roles\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\DeletedRecordLine;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthRoles::getOverview()` answers (`RolesPage` in the API document). */
final readonly class RolesOverview
{
    /**
     * @internal
     *
     * @param list<DeletedRecordLine> $deletedRoles
     */
    public function __construct(
        /** The name of the galaxy the solar system belongs to, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy the solar system belongs to. */
        public int $galaxyId,
        /** The ID of the solar system the roles belong to. */
        public int $solarSystemId,
        /** Whether your roles let you create, change, delete and restore the solar system's roles (rbac:write). */
        public bool $mayWrite,
        /**
         * Roles in this solar system deleted within the 30-day undo window (newest first, up to 100). Empty
         * unless your roles allow editing roles (rbac:write).
         */
        public array $deletedRoles,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            mayWrite: AnswerValues::requiredFlag(value: $answer['may_write'] ?? null),
            deletedRoles: array_map(
                DeletedRecordLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['deleted_roles'] ?? null)),
            ),
        );
    }
}
