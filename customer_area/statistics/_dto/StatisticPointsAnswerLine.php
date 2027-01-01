<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\statistics\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\SignInMethod;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** One of `StatisticPointsAnswer::$lines` (`StatisticPointsAnswerLine` in the API document). */
final readonly class StatisticPointsAnswerLine
{
    /**
     * @internal
     *
     * @param list<StatisticPointsAnswerPoint> $points
     */
    public function __construct(
        /**
         * The sign-in method this line counts, for sign-ins broken down by method. Null for sign-ins through a
         * sign-in provider, and for a statistic that is not broken down by method.
         */
        public SignInMethod|int|null $signInMethod,
        /** The line's points, oldest first, with one point for each slice of the range. */
        public array $points,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            signInMethod: isset($answer['sign_in_method'])
                ? AnswerValues::intCase(enum: SignInMethod::class, value: $answer['sign_in_method'])
                : null,
            points: array_map(
                StatisticPointsAnswerPoint::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['points'] ?? null)),
            ),
        );
    }
}
