<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\permissions\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthPlanetPermissions::get()` answers (`PermissionPage` in the API document). */
final readonly class PermissionRecord
{
    /** @internal */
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
        /** The ID of the permission's resource. */
        public int $resourceId,
        /** The name of the permission's resource. */
        public string $resourceName,
        /** The path of the resource's page. */
        public string $resourcePageUrl,
        /** The permission's ID. */
        public int $permissionId,
        /** The permission's action: the part after the colon in resource:action. */
        public string $action,
        /** The permission as access tokens carry it, in the form resource:action. */
        public string $permission,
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
            resourcePageUrl: AnswerValues::requiredText(value: $answer['resource_page_url'] ?? null),
            permissionId: AnswerValues::requiredId(value: $answer['permission_id'] ?? null),
            action: AnswerValues::requiredText(value: $answer['action'] ?? null),
            permission: AnswerValues::requiredText(value: $answer['permission'] ?? null),
        );
    }
}
