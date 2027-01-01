<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\statistics\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `StatisticPointsAnswerLine::$points` (`StatisticPointsAnswerPoint` in the API document). */
final readonly class StatisticPointsAnswerPoint
{
    /** @internal */
    public function __construct(
        /** The start of the slice, in UTC. */
        public string $start,
        /**
         * The value for the slice. It is null when the slice has not been counted yet, when counting began
         * partway through it, or when the value is no longer kept at this slice length.
         */
        public ?int $value,
        /**
         * True when the value is not final yet and can still change, either because the hour, day, or week has
         * not ended or because it has not been fully counted.
         */
        public bool $open,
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
            value: AnswerValues::number(value: $answer['value'] ?? null),
            open: AnswerValues::requiredFlag(value: $answer['open'] ?? null),
        );
    }
}
