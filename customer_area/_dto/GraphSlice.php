<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `Graph::$slices` (`GraphSlice` in the API document). */
final readonly class GraphSlice
{
    /**
     * @internal
     *
     * @param list<int> $values
     */
    public function __construct(
        /** When the slice starts, in UTC. */
        public string $start,
        /**
         * True for a slice whose values are not final yet, either because it has not ended or because it has
         * not been fully counted. It is listed in the table of numbers but not drawn.
         */
        public bool $open,
        /**
         * The slice's start time as shown in the table of numbers. For the unfinished slice, it also says that
         * its values are not final.
         */
        public string $name,
        /** The label under the graph for this slice on a wide screen. It is empty for slices without a label. */
        public string $axisLabel,
        /** The label under the graph for this slice on a phone. It is empty for slices without a label. */
        public string $phoneAxisLabel,
        /**
         * Each line's value in this slice, in the order of the graph's lines. A null value is a gap in the
         * line.
         */
        public array $values,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            start: AnswerValues::requiredText(value: $answer['start'] ?? null),
            open: AnswerValues::requiredFlag(value: $answer['open'] ?? null),
            name: AnswerValues::requiredText(value: $answer['name'] ?? null),
            axisLabel: AnswerValues::requiredText(value: $answer['axis_label'] ?? null),
            phoneAxisLabel: AnswerValues::requiredText(value: $answer['phone_axis_label'] ?? null),
            values: AnswerValues::numbers(value: AnswerValues::requiredArray(value: $answer['values'] ?? null)),
        );
    }
}
