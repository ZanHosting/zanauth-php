<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\credentials\_dto;

use ZanHosting\ZanAuth\_enum\M2mCredentialKind;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `AccountCredentialSearchAnswer::$rows` (`AccountCredential` in the API document). */
final readonly class AccountCredential
{
    /** @internal */
    public function __construct(
        /** The credential's ID, which is also its client_id. */
        public int $credentialId,
        /** The kind of credential: a static key, a client secret or a public key. */
        public M2mCredentialKind|string $kind,
        /** The kind of credential, formatted for display. */
        public string $kindLabel,
        /** The name the credential was given. */
        public string $name,
        /** When the credential expires, formatted for display. */
        public string $expiresLabel,
        /**
         * Path to send a DELETE request to revoke this credential. Ends in ?_method=DELETE for HTML form
         * submissions.
         */
        public string $removeUrl,
        /** When the credential stops working, in Unix seconds. Null if it does not expire. */
        public ?int $expiresAt = null,
        /**
         * Whole days from today to the day the credential ends, counted in UTC. 0 means it ends today and -1
         * means it ended yesterday. Null if it does not expire.
         */
        public ?int $daysLeft = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            credentialId: AnswerValues::requiredId(value: $answer['credential_id'] ?? null),
            kind: AnswerValues::stringCase(enum: M2mCredentialKind::class, value: $answer['kind'] ?? null),
            kindLabel: AnswerValues::requiredText(value: $answer['kind_label'] ?? null),
            name: AnswerValues::requiredText(value: $answer['name'] ?? null),
            expiresLabel: AnswerValues::requiredText(value: $answer['expires_label'] ?? null),
            removeUrl: AnswerValues::requiredText(value: $answer['remove_url'] ?? null),
            expiresAt: AnswerValues::number(value: $answer['expires_at'] ?? null),
            daysLeft: AnswerValues::number(value: $answer['days_left'] ?? null),
        );
    }
}
