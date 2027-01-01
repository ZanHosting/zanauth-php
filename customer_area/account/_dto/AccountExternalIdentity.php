<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `AccountRecord::$externalIdentities` (`AccountExternalIdentity` in the API document). */
final readonly class AccountExternalIdentity
{
    /** @internal */
    public function __construct(
        /** The linked external account's ID, used to unlink it. */
        public int $identityId,
        /** Display name of the sign-in provider for this linked account. */
        public string $providerName,
        /** When this external account was last used, formatted for display. */
        public string $usedLabel,
        /**
         * Path to send a DELETE request to unlink this external account. Ends in ?_method=DELETE for HTML form
         * submissions.
         */
        public string $unlinkUrl,
        /**
         * When the user last signed in with this external account, in Unix seconds. Omitted if it has never
         * been used.
         */
        public ?int $lastUsedAt = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            identityId: AnswerValues::requiredId(value: $answer['identity_id'] ?? null),
            providerName: AnswerValues::requiredText(value: $answer['provider_name'] ?? null),
            usedLabel: AnswerValues::requiredText(value: $answer['used_label'] ?? null),
            unlinkUrl: AnswerValues::requiredText(value: $answer['unlink_url'] ?? null),
            lastUsedAt: AnswerValues::number(value: $answer['last_used_at'] ?? null),
        );
    }
}
