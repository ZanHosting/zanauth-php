<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `Pagination::$pageButtons` (`PageButton` in the API document). */
final readonly class PageButton
{
    /** @internal */
    public function __construct(
        /** The page number this button links to, or null for a gap representing skipped pages. */
        public ?int $page,
        /** Whether this button is for the current page. */
        public bool $current,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            page: AnswerValues::number(value: $answer['page'] ?? null),
            current: AnswerValues::requiredFlag(value: $answer['current'] ?? null),
        );
    }
}
