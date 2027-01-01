<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\statistics\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\GraphRange;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\statistics\_enum\StatisticBreakdown;
use ZanHosting\ZanAuth\customer_area\statistics\_enum\StatisticKind;
use ZanHosting\ZanAuth\customer_area\statistics\_enum\StatisticName;
use function array_map;

/** One of `StatisticsAnswer::$statistics` (`StatisticsAnswerEntry` in the API document). */
final readonly class StatisticsAnswerEntry
{
    /**
     * @internal
     *
     * @param list<GraphRange|string> $ranges
     */
    public function __construct(
        /** The number that identifies the statistic in the URL for its points. It never changes. */
        public StatisticName|int $statistic,
        /** The statistic's name. */
        public string $name,
        /** What the statistic measures. */
        public string $description,
        /**
         * How the statistic's points are aggregated. With count, each value is a number of events, so a longer
         * slice is the sum of its days. With level, each value is measured at a moment in time, so a longer
         * slice takes the value of its last day. With unique per day, each value is a number of distinct items
         * in one UTC day, so a longer slice is the average of its days.
         */
        public StatisticKind|string $kind,
        /**
         * The dimension the statistic's points are broken down by, with one line for each value. Null when the
         * statistic has a single line.
         */
        public StatisticBreakdown|string|null $brokenDownBy,
        /**
         * The ranges the statistic supports. A statistic kept by day only does not support the day range,
         * which is hourly.
         */
        public array $ranges,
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
            name: AnswerValues::requiredText(value: $answer['name'] ?? null),
            description: AnswerValues::requiredText(value: $answer['description'] ?? null),
            kind: AnswerValues::stringCase(enum: StatisticKind::class, value: $answer['kind'] ?? null),
            brokenDownBy: isset($answer['broken_down_by'])
                ? AnswerValues::stringCase(enum: StatisticBreakdown::class, value: $answer['broken_down_by'])
                : null,
            ranges: array_map(static fn(mixed $entry): GraphRange|string => AnswerValues::stringCase(
                enum: GraphRange::class,
                value: $entry,
            ), AnswerValues::requiredList(value: $answer['ranges'] ?? null)),
        );
    }
}
