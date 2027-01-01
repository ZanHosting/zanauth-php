<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\SignInMethod;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `BeingRecord::$methodLines` (`BeingMethodLine` in the API document). */
final readonly class BeingMethodLine
{
    /** @internal */
    public function __construct(
        /** The sign-in method: password, email code, passkey, authenticator code. */
        public SignInMethod|int $method,
        /** The sign-in method, formatted for display: Password, Email code, Passkey, or Authenticator code. */
        public string $label,
        /**
         * Path to send a DELETE request to remove this sign-in method from the user. Ends in ?_method=DELETE
         * for HTML form submissions.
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
            method: AnswerValues::intCase(enum: SignInMethod::class, value: $answer['method'] ?? null),
            label: AnswerValues::requiredText(value: $answer['label'] ?? null),
            removeUrl: AnswerValues::requiredText(value: $answer['remove_url'] ?? null),
        );
    }
}
