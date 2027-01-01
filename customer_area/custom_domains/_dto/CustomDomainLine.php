<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\custom_domains\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\custom_domains\_enum\CustomDomainStatus;

/** One of `CustomDomainsAnswer::$customDomains` (`CustomDomainLine` in the API document). */
final readonly class CustomDomainLine
{
    /**
     * @internal
     *
     * @param list<string> $steps
     */
    public function __construct(
        /** The custom domain's ID. */
        public int $customDomainId,
        /**
         * A hostname you own (up to 253 characters) for serving the solar system's sign-in pages once its DNS
         * record is configured. Stored in lowercase; hostnames under ZanAuth's own domain are not allowed.
         */
        public string $hostname,
        /** Current setup status of this domain: saved, checking DNS, issuing certificate, or active. */
        public CustomDomainStatus|int $status,
        /**
         * The four setup steps in order (Saved, DNS record, Certificate and Active), each marked as done, in
         * progress or not reached yet.
         */
        public array $steps,
        /** Display message describing the error from the last check, or empty if there is no error. */
        public string $problemLabel,
        /**
         * Target hostname for your DNS record. Add a CNAME record pointing your custom domain to this hostname
         * (the solar system's primary ZanAuth subdomain).
         */
        public string $trafficRecordTarget,
        /** Path to send a POST request to verify this domain. */
        public string $verifyUrl,
        /**
         * Path to send a DELETE request to remove this domain. Ends in ?_method=DELETE so HTML forms can
         * submit it via POST.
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
            customDomainId: AnswerValues::requiredId(value: $answer['custom_domain_id'] ?? null),
            hostname: AnswerValues::requiredText(value: $answer['hostname'] ?? null),
            status: AnswerValues::intCase(enum: CustomDomainStatus::class, value: $answer['status'] ?? null),
            steps: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['steps'] ?? null)),
            problemLabel: AnswerValues::requiredText(value: $answer['problem_label'] ?? null),
            trafficRecordTarget: AnswerValues::requiredText(value: $answer['traffic_record_target'] ?? null),
            verifyUrl: AnswerValues::requiredText(value: $answer['verify_url'] ?? null),
            removeUrl: AnswerValues::requiredText(value: $answer['remove_url'] ?? null),
        );
    }
}
