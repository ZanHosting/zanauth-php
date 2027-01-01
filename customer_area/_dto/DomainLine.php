<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `SolarSystemSettingsRecord::$domains` (`DomainLine` in the API document). */
final readonly class DomainLine
{
    /** @internal */
    public function __construct(
        /** The subdomain's ID. */
        public int $subdomainId,
        /** A subdomain of ZanAuth's domain where the solar system's sign-in pages are served. */
        public string $hostname,
        /**
         * Path to send a DELETE request to stop serving sign-in pages at this subdomain. Ends in
         * ?_method=DELETE so HTML forms can submit it via POST.
         */
        public string $removeUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            subdomainId: AnswerValues::requiredId(value: $answer['subdomain_id'] ?? null),
            hostname: AnswerValues::requiredText(value: $answer['hostname'] ?? null),
            removeUrl: AnswerValues::requiredText(value: $answer['remove_url'] ?? null),
        );
    }
}
