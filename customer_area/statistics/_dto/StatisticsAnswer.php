<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\statistics\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthStatistics::list()` answers (`StatisticsAnswer` in the API document). */
final readonly class StatisticsAnswer
{
    /**
     * @internal
     *
     * @param list<StatisticsAnswerEntry> $statistics
     */
    public function __construct(
        /** The statistics you can read, always in the same order. */
        public array $statistics,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            statistics: array_map(
                StatisticsAnswerEntry::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['statistics'] ?? null)),
            ),
        );
    }
}
