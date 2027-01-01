<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\resources\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\DeletedRecordLine;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthPlanetResources::get()` answers (`ResourcePage` in the API document). */
final readonly class ResourceRecord
{
    /**
     * @internal
     *
     * @param list<DeletedRecordLine> $deletedPermissions
     */
    public function __construct(
        /** The galaxy's name, used in the breadcrumb trail. */
        public string $galaxyDisplayName,
        /** The solar system's name, used in the breadcrumb trail. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy this page belongs to. */
        public int $galaxyId,
        /** The ID of the solar system this page belongs to. */
        public int $solarSystemId,
        /** The planet's ID, which is also its client_id. */
        public int $planetId,
        /** The planet's name, which users see when they sign in. */
        public string $planetDisplayName,
        /** Whether your roles let you change the planet's resources and permissions (rbac:write). */
        public bool $mayWritePermissions,
        /** The resource's ID. */
        public int $resourceId,
        /** The resource's name, as it appears in an access token's permissions (resource:action). */
        public string $resourceName,
        /** Permissions deleted within the last 30 days, newest first, for those who may restore them. */
        public array $deletedPermissions,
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
            planetId: AnswerValues::requiredId(value: $answer['planet_id'] ?? null),
            planetDisplayName: AnswerValues::requiredText(value: $answer['planet_display_name'] ?? null),
            mayWritePermissions: AnswerValues::requiredFlag(value: $answer['may_write_permissions'] ?? null),
            resourceId: AnswerValues::requiredId(value: $answer['resource_id'] ?? null),
            resourceName: AnswerValues::requiredText(value: $answer['resource_name'] ?? null),
            deletedPermissions: array_map(
                DeletedRecordLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['deleted_permissions'] ?? null)),
            ),
        );
    }
}
