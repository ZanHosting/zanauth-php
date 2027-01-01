<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\roles\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\DeletedRecordLine;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthRoles::restore()` answers (`RoleRestoreAnswer` in the API document). */
final readonly class RoleRestoreAnswer
{
    /**
     * @internal
     *
     * @param list<DeletedRecordLine> $deletedRoles
     */
    public function __construct(
        /**
         * Roles in this solar system still deleted after the restore, within the 30-day undo window (newest
         * first, up to 100).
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
            deletedRoles: array_map(
                DeletedRecordLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['deleted_roles'] ?? null)),
            ),
        );
    }
}
