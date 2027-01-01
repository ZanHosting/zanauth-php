<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\email_domains\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthSignInProviderEmailDomains::create()` answers (`EmailDomainLine` in the API document). */
final readonly class EmailDomainLine
{
    /** @internal */
    public function __construct(
        /** The ID of the email domain. */
        public int $domainId,
        /** The email domain, such as example.com. It also covers its subdomains. */
        public string $domain,
        /** The name of the TXT record to add to the domain's DNS. */
        public string $recordName,
        /** The value of that TXT record. */
        public string $recordValue,
        /** Whether the TXT record was found, so email addresses in the domain count as verified. */
        public bool $verified,
        /** Display label showing whether the domain is verified and since when. */
        public string $statusLabel,
        /**
         * Path to send a DELETE request to remove this domain. Ends in ?_method=DELETE so HTML forms can
         * submit it via POST.
         */
        public string $removeUrl,
        /**
         * The other switched-on connections of the galaxy that proved this domain, shown to people who manage
         * the galaxy's members; null otherwise.
         */
        public ?string $alsoProvedBy = null,
        /** Path to send a POST request to check the domain's TXT record and verify it. */
        public ?string $verifyUrl = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            domainId: AnswerValues::requiredId(value: $answer['domain_id'] ?? null),
            domain: AnswerValues::requiredText(value: $answer['domain'] ?? null),
            recordName: AnswerValues::requiredText(value: $answer['record_name'] ?? null),
            recordValue: AnswerValues::requiredText(value: $answer['record_value'] ?? null),
            verified: AnswerValues::requiredFlag(value: $answer['verified'] ?? null),
            statusLabel: AnswerValues::requiredText(value: $answer['status_label'] ?? null),
            removeUrl: AnswerValues::requiredText(value: $answer['remove_url'] ?? null),
            alsoProvedBy: AnswerValues::text(value: $answer['also_proved_by'] ?? null),
            verifyUrl: AnswerValues::text(value: $answer['verify_url'] ?? null),
        );
    }
}
