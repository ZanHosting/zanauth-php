<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/**
 * `CredentialEndsAnswer::$pagination` (`Pagination` in the API document).
 * Pagination metadata for the current page of results.
 */
final readonly class Pagination
{
    /**
     * @internal
     *
     * @param list<PageButton> $pageButtons
     */
    public function __construct(
        /** The current page number, starting at 1. */
        public int $page,
        /** The number of results shown on each page. */
        public int $resultsPerPage,
        /** How many results matched in total, across all pages. */
        public ?int $totalResults,
        /** The total number of pages. This is 1 when no results match. */
        public int $pageCount,
        /** The 1-based position of the first result on this page, or null when no results match. */
        public ?int $firstResult,
        /** The 1-based position of the last result on this page, or null when no results match. */
        public ?int $lastResult,
        /** The number of the previous page, or null on the first page. */
        public ?int $previousPage,
        /** The number of the next page, or null on the last page. */
        public ?int $nextPage,
        /**
         * The pagination buttons to display: the first and last pages, the pages near the current page, and a
         * gap entry for each skipped range.
         */
        public array $pageButtons,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            page: AnswerValues::requiredNumber(value: $answer['page'] ?? null),
            resultsPerPage: AnswerValues::requiredNumber(value: $answer['results_per_page'] ?? null),
            totalResults: AnswerValues::number(value: $answer['total_results'] ?? null),
            pageCount: AnswerValues::requiredNumber(value: $answer['page_count'] ?? null),
            firstResult: AnswerValues::number(value: $answer['first_result'] ?? null),
            lastResult: AnswerValues::number(value: $answer['last_result'] ?? null),
            previousPage: AnswerValues::number(value: $answer['previous_page'] ?? null),
            nextPage: AnswerValues::number(value: $answer['next_page'] ?? null),
            pageButtons: array_map(
                PageButton::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['page_buttons'] ?? null)),
            ),
        );
    }
}
