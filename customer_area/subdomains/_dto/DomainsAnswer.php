<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\subdomains\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\DomainLine;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthSubdomains::create()` answers (`DomainsAnswer` in the API document). */
final readonly class DomainsAnswer
{
    /**
     * @internal
     *
     * @param list<DomainLine> $domains
     */
    public function __construct(
        /**
         * The subdomains of ZanAuth's domain where the solar system's sign-in pages are served, after the
         * change.
         */
        public array $domains,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            domains: array_map(
                DomainLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['domains'] ?? null)),
            ),
        );
    }
}
