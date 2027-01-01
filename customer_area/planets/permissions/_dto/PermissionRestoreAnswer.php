<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\permissions\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\DeletedRecordLine;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthPlanetPermissions::restore()` answers (`PermissionRestoreAnswer` in the API document). */
final readonly class PermissionRestoreAnswer
{
    /**
     * @internal
     *
     * @param list<DeletedRecordLine> $deletedPermissions
     */
    public function __construct(
        /** The permissions still deleted, newest first. */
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
            deletedPermissions: array_map(
                DeletedRecordLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['deleted_permissions'] ?? null)),
            ),
        );
    }
}
