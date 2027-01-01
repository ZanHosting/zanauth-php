<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `AccountRecord::$passkeys` (`AccountPasskey` in the API document). */
final readonly class AccountPasskey
{
    /** @internal */
    public function __construct(
        /** The passkey's ID, used to remove it. */
        public int $passkeyId,
        /** The name of the passkey's provider, or Passkey if ZanAuth does not recognize the provider. */
        public string $name,
        /** When the passkey was last used, formatted for display. */
        public string $usedLabel,
        /**
         * Whether the passkey's authenticator has performed user verification (the WebAuthn UV flag, set after
         * checking the user's fingerprint, face, PIN or screen lock), either when the passkey was created or
         * during a later sign-in. Null if the passkey was added before this was recorded and has not been used
         * since.
         */
        public ?bool $userVerified,
        /** What userVerified means for this passkey, formatted for display. */
        public string $userVerificationLabel,
        /**
         * Path to send a DELETE request to remove this passkey. Ends in ?_method=DELETE for HTML form
         * submissions.
         */
        public string $removeUrl,
        /** When the passkey was last used, in Unix seconds. Omitted if it has never been used. */
        public ?int $usedAt = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            passkeyId: AnswerValues::requiredId(value: $answer['passkey_id'] ?? null),
            name: AnswerValues::requiredText(value: $answer['name'] ?? null),
            usedLabel: AnswerValues::requiredText(value: $answer['used_label'] ?? null),
            userVerified: AnswerValues::flag(value: $answer['user_verified'] ?? null),
            userVerificationLabel: AnswerValues::requiredText(value: $answer['user_verification_label'] ?? null),
            removeUrl: AnswerValues::requiredText(value: $answer['remove_url'] ?? null),
            usedAt: AnswerValues::number(value: $answer['used_at'] ?? null),
        );
    }
}
