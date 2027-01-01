<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\target_types\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthTargetTypes::declare()` answers (`TargetTypesAnswer` in the API document). */
final readonly class TargetTypesAnswer
{
    /**
     * @internal
     *
     * @param list<SavedTargetType> $targetTypes
     */
    public function __construct(
        /** The solar system's target types, oldest first. */
        public array $targetTypes,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            targetTypes: array_map(
                SavedTargetType::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['target_types'] ?? null)),
            ),
        );
    }
}
