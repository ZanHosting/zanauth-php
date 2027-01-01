<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\GraphRange;
use ZanHosting\ZanAuth\customer_area\_enum\GraphShape;
use ZanHosting\ZanAuth\customer_area\_enum\GraphValueFormat;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** `SolarSystemRecord::$signIns` (`Graph` in the API document). */
final readonly class Graph
{
    /**
     * @internal
     *
     * @param list<int> $scaleMarks
     * @param list<GraphSlice> $slices
     * @param list<GraphLine> $lines
     */
    public function __construct(
        /**
         * The graph's title, describing what each point represents for the chosen range (for example,
         * "Requests per day" or "Unique visitors per day, averaged over each week"). It is null for graphs
         * without a title, such as a sparkline in a number tile.
         */
        public ?string $title,
        /**
         * The time range the graph covers: day (the last 24 whole hours, by the hour), week (the last 7 whole
         * days), month (the last 30 whole days) or year (the last 52 whole weeks, by the week).
         */
        public GraphRange|string $range,
        /**
         * How the graph is drawn: lines (each line drawn on its own), stacked bars (one bar per time slice,
         * with each line's value stacked) or sparkline (one small line scaled from its own lowest value to its
         * highest).
         */
        public GraphShape|string $shape,
        /**
         * How the graph's numbers are written: count (whole numbers) or us cents (whole US cents, written as
         * dollars).
         */
        public GraphValueFormat|string $valueFormat,
        /** A one-sentence description of the graph for screen readers. */
        public string $summary,
        /** Whether any slice drawn has a number. Where none has, the summary stands in the drawing's place. */
        public bool $recorded,
        /**
         * The values of the five marks on the graph's vertical scale, from the bottom up. The first is 0 and
         * the last is the top of the scale.
         */
        public array $scaleMarks,
        /**
         * The time slices of the graph, oldest first, with each line's value in each slice. The graph draws
         * the slices whose values are final, up to the last one with a value. Slices that are still being
         * counted and have a value follow, marked open, and are listed only in the table of numbers.
         */
        public array $slices,
        /** The graph's lines as drawn, in the same order as the values in each slice. */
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
            title: AnswerValues::text(value: $answer['title'] ?? null),
            range: AnswerValues::stringCase(enum: GraphRange::class, value: $answer['range'] ?? null),
            shape: AnswerValues::stringCase(enum: GraphShape::class, value: $answer['shape'] ?? null),
            valueFormat: AnswerValues::stringCase(
                enum: GraphValueFormat::class,
                value: $answer['value_format'] ?? null,
            ),
            summary: AnswerValues::requiredText(value: $answer['summary'] ?? null),
            recorded: AnswerValues::requiredFlag(value: $answer['recorded'] ?? null),
            scaleMarks: AnswerValues::numbers(value: AnswerValues::requiredArray(
                value: $answer['scale_marks'] ?? null,
            )),
            slices: array_map(
                GraphSlice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['slices'] ?? null)),
            ),
            lines: array_map(
                GraphLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['lines'] ?? null)),
            ),
        );
    }
}
