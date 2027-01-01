<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\DeletedRecordLine;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthBeings::restore()` answers (`BeingRestoreAnswer` in the API document). */
final readonly class BeingRestoreAnswer
{
    /**
     * @internal
     *
     * @param list<DeletedRecordLine> $deletedBeings
     */
    public function __construct(
        /**
         * Beings in this solar system that remain deleted after the restore (within the 30-day undo window),
         * newest first, up to 100.
         */
        public array $deletedBeings,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            deletedBeings: array_map(
                DeletedRecordLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['deleted_beings'] ?? null)),
            ),
        );
    }
}
