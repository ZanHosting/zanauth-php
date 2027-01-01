<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\statistics\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\GraphRange;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\statistics\_enum\StatisticBreakdown;
use ZanHosting\ZanAuth\customer_area\statistics\_enum\StatisticName;
use function array_map;

/** What `ZanAuthStatistics::get()` answers (`StatisticPointsAnswer` in the API document). */
final readonly class StatisticPointsAnswer
{
    /**
     * @internal
     *
     * @param list<StatisticPointsAnswerLine> $lines
     */
    public function __construct(
        /** The number that identifies the statistic. */
        public StatisticName|int $statistic,
        /** The range the points cover. */
        public GraphRange|string $range,
        /**
         * The length of each slice in seconds: 3600 for an hour, 86400 for a day, or 604800 for a week
         * starting on Monday.
         */
        public int $sliceSeconds,
        /** The dimension the lines are broken down by. Null when the statistic has a single line. */
        public StatisticBreakdown|string|null $brokenDownBy,
        /**
         * The statistic's lines. A statistic broken down by a dimension has one line for each value that has
         * recorded data, so it has no lines before any data is recorded.
         */
        public array $lines,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            statistic: AnswerValues::intCase(enum: StatisticName::class, value: $answer['statistic'] ?? null),
            range: AnswerValues::stringCase(enum: GraphRange::class, value: $answer['range'] ?? null),
            sliceSeconds: AnswerValues::requiredNumber(value: $answer['slice_seconds'] ?? null),
            brokenDownBy: isset($answer['broken_down_by'])
                ? AnswerValues::stringCase(enum: StatisticBreakdown::class, value: $answer['broken_down_by'])
                : null,
            lines: array_map(
                StatisticPointsAnswerLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['lines'] ?? null)),
            ),
        );
    }
}
