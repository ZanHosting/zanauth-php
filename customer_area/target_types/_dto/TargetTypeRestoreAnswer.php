<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\target_types\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\DeletedRecordLine;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthTargetTypes::restore()` answers (`TargetTypeRestoreAnswer` in the API document). */
final readonly class TargetTypeRestoreAnswer
{
    /**
     * @internal
     *
     * @param list<DeletedRecordLine> $deletedTargetTypes
     */
    public function __construct(
        /** The target types still deleted, newest first. */
        public array $deletedTargetTypes,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            deletedTargetTypes: array_map(
                DeletedRecordLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['deleted_target_types'] ?? null)),
            ),
        );
    }
}
