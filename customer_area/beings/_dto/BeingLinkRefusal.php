<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** `BeingLinkedAccounts::$linkRefusal` (`BeingLinkRefusal` in the API document). */
final readonly class BeingLinkRefusal
{
    /** @internal */
    public function __construct(
        /** Unix timestamp of when the external sign-in could not be linked. */
        public int $refusedAt,
        /** Human-readable explanation of why the external sign-in could not be linked. */
        public string $line,
        /**
         * Console path to the being that holds the conflicting account when it is in this solar system, or an
         * empty string otherwise.
         */
        public string $holderUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            refusedAt: AnswerValues::requiredNumber(value: $answer['refused_at'] ?? null),
            line: AnswerValues::requiredText(value: $answer['line'] ?? null),
            holderUrl: AnswerValues::requiredText(value: $answer['holder_url'] ?? null),
        );
    }
}
