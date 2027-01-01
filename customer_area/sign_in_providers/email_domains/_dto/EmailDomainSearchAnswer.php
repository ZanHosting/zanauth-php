<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\email_domains\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\Pagination;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/**
 * What `ZanAuthSignInProviderEmailDomains::list()` answers (`EmailDomainSearchAnswer` in the API
 * document).
 */
final readonly class EmailDomainSearchAnswer
{
    /**
     * @internal
     *
     * @param list<EmailDomainLine> $rows
     */
    public function __construct(
        /** Pagination details for this page of results. */
        public Pagination $pagination,
        /** Matching email domains, ordered by domain. */
        public array $rows,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            pagination: Pagination::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['pagination'] ?? null,
            )),
            rows: array_map(
                EmailDomainLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['rows'] ?? null)),
            ),
        );
    }
}
