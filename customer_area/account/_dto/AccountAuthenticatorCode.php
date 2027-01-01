<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `AccountRecord::$authenticatorCodes` (`AccountAuthenticatorCode` in the API document). */
final readonly class AccountAuthenticatorCode
{
    /** @internal */
    public function __construct(
        /** The authenticator app's ID, used to remove it. */
        public int $authenticatorCodeId,
        /** The name the user gave this authenticator app. */
        public string $name,
        /** When the authenticator app was last used, formatted for display. */
        public string $usedLabel,
        /** When the authenticator app expires, formatted for display. */
        public string $expiresLabel,
        /**
         * Path to send a DELETE request to remove this authenticator app. Ends in ?_method=DELETE for HTML
         * form submissions.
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
            authenticatorCodeId: AnswerValues::requiredId(value: $answer['authenticator_code_id'] ?? null),
            name: AnswerValues::requiredText(value: $answer['name'] ?? null),
            usedLabel: AnswerValues::requiredText(value: $answer['used_label'] ?? null),
            expiresLabel: AnswerValues::requiredText(value: $answer['expires_label'] ?? null),
            removeUrl: AnswerValues::requiredText(value: $answer['remove_url'] ?? null),
        );
    }
}
