<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `DeletionPreview::$counts` (`DeletionCount` in the API document). */
final readonly class DeletionCount
{
    /** @internal */
    public function __construct(
        /** Display label for the type of record, such as invites or sign-in methods. */
        public string $recordTypeLabel,
        /** Number of records of this type that will be deleted along with the parent record. */
        public int $count,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            recordTypeLabel: AnswerValues::requiredText(value: $answer['record_type_label'] ?? null),
            count: AnswerValues::requiredNumber(value: $answer['count'] ?? null),
        );
    }
}
