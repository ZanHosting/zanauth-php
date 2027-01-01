<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `AccountRecord::$emails` (`AccountEmail` in the API document). */
final readonly class AccountEmail
{
    /** @internal */
    public function __construct(
        /** The ID of this sign-in email address, used to remove it. */
        public int $emailId,
        /** The email address. */
        #[SensitiveParameter] public string $address,
        /**
         * Path to send a DELETE request to remove this email address. Ends in ?_method=DELETE for HTML form
         * submissions.
         */
        public string $removeUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            emailId: AnswerValues::requiredId(value: $answer['email_id'] ?? null),
            address: AnswerValues::requiredText(value: $answer['address'] ?? null),
            removeUrl: AnswerValues::requiredText(value: $answer['remove_url'] ?? null),
        );
    }
}
