<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\custom_domains\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthCustomDomains::check()` answers (`CustomDomainsAnswer` in the API document). */
final readonly class CustomDomainsAnswer
{
    /**
     * @internal
     *
     * @param list<CustomDomainLine> $customDomains
     */
    public function __construct(
        /**
         * The custom domains this request changed or checked, as they are now, together with the solar
         * system's custom domains that are being verified or are waiting for their certificate (up to 20),
         * sorted by hostname. Use the search to list all of them.
         */
        public array $customDomains,
        /**
         * Whether any domain is currently being verified or awaiting its certificate. The page polls every 5
         * seconds while this is true.
         */
        public bool $checksUnderWay,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            customDomains: array_map(
                CustomDomainLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['custom_domains'] ?? null)),
            ),
            checksUnderWay: AnswerValues::requiredFlag(value: $answer['checks_under_way'] ?? null),
        );
    }
}
