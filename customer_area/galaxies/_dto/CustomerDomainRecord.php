<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `CustomerSolarSystemAnswer::$emailDomains` (`CustomerDomainRecord` in the API document). */
final readonly class CustomerDomainRecord
{
    /** @internal */
    public function __construct(
        /** The email domain. */
        public string $domain,
        /** The name of the TXT record to add at the domain’s DNS. */
        public string $recordName,
        /** The value of that TXT record. */
        public string $recordValue,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            domain: AnswerValues::requiredText(value: $answer['domain'] ?? null),
            recordName: AnswerValues::requiredText(value: $answer['record_name'] ?? null),
            recordValue: AnswerValues::requiredText(value: $answer['record_value'] ?? null),
        );
    }
}
