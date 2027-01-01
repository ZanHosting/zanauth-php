<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\roles\permissions\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `GrantedPermissionSearchAnswer::$rows` (`RolePermissionLine` in the API document). */
final readonly class RolePermissionLine
{
    /** @internal */
    public function __construct(
        /** The permission's ID. */
        public int $permissionId,
        /** The name of the planet (app) that owns the permission's resource. */
        public string $planetName,
        /** The permission, written as resource:action. */
        public string $permission,
        /**
         * Path for a DELETE request to revoke this permission from the role. Ends in ?_method=DELETE for HTML
         * form submission.
         */
        public string $removeUrl,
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
            planetName: AnswerValues::requiredText(value: $answer['planet_name'] ?? null),
            permission: AnswerValues::requiredText(value: $answer['permission'] ?? null),
            removeUrl: AnswerValues::requiredText(value: $answer['remove_url'] ?? null),
        );
    }
}
