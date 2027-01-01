<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthBeings::removeSignInMethod()` answers (`BeingMethods` in the API document). */
final readonly class BeingMethods
{
    /**
     * @internal
     *
     * @param list<BeingMethodLine> $methodLines
     */
    public function __construct(
        /** The sign-in methods configured for this user after the change. */
        public array $methodLines,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            methodLines: array_map(
                BeingMethodLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['method_lines'] ?? null)),
            ),
        );
    }
}
