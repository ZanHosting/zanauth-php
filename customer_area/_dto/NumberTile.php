<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\TileNumberKind;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `SolarSystemRecord::$numberTiles` (`NumberTile` in the API document). */
final readonly class NumberTile
{
    /** @internal */
    public function __construct(
        /**
         * The tile's name as shown above its number, such as "Sign-ins" or "Unique visitors". It does not
         * repeat the range, which is already shown next to the tile.
         */
        public string $name,
        /**
         * What kind of number the tile shows, on a line under the number: "at the last count" for the most
         * recent count, or "average per day" for an average of the days in the range. It is null for a total,
         * which the name describes on its own.
         */
        public ?string $qualifier,
        /** The tile's number. It is null when the sparkline has no values in the range. */
        public ?int $number,
        /**
         * What the number represents: sum (the total of the slices in the range that are fully counted),
         * latest (the most recent count, which can be from a slice that is still being counted), or average
         * per day (the average across the days in the range that are fully counted, for a daily distinct
         * count).
         */
        public TileNumberKind|string $numberKind,
        /** A one-sentence description of the tile for screen readers. */
        public string $summary,
        /** A single-line graph of the tile's statistic over the range, drawn as a sparkline. */
        public Graph $sparkline,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            name: AnswerValues::requiredText(value: $answer['name'] ?? null),
            qualifier: AnswerValues::text(value: $answer['qualifier'] ?? null),
            number: AnswerValues::number(value: $answer['number'] ?? null),
            numberKind: AnswerValues::stringCase(enum: TileNumberKind::class, value: $answer['number_kind'] ?? null),
            summary: AnswerValues::requiredText(value: $answer['summary'] ?? null),
            sparkline: Graph::fromAnswer(answer: AnswerValues::requiredArray(value: $answer['sparkline'] ?? null)),
        );
    }
}
