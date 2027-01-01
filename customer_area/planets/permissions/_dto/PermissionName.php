<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\permissions\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthPlanetPermissions::update()` answers (`PermissionName` in the API document). */
final readonly class PermissionName
{
    /** @internal */
    public function __construct(
        /** The permission's ID. */
        public int $permissionId,
        /** The permission's action after the change. */
        public string $action,
        /** The permission as access tokens now carry it, in the form resource:action. */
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
            permissionId: AnswerValues::requiredId(value: $answer['permission_id'] ?? null),
            action: AnswerValues::requiredText(value: $answer['action'] ?? null),
            permission: AnswerValues::requiredText(value: $answer['permission'] ?? null),
        );
    }
}
