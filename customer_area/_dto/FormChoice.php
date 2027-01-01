<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `PaymentProcessorRecord::$solarSystemChoices` (`FormChoice` in the API document). */
final readonly class FormChoice
{
    /** @internal */
    public function __construct(
        /** The value to send for this choice. */
        public string $value,
        /** The label a form shows for this choice. */
        public string $label,
        /** Whether this choice is selected. */
        public bool $chosen,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            value: AnswerValues::requiredText(value: $answer['value'] ?? null),
            label: AnswerValues::requiredText(value: $answer['label'] ?? null),
            chosen: AnswerValues::requiredFlag(value: $answer['chosen'] ?? null),
        );
    }
}
