<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_enum\ProfileFieldType;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `BeingRecord::$privateData` (`PrivateDataLine` in the API document). */
final readonly class PrivateDataLine
{
    /** @internal */
    public function __construct(
        /**
         * The kind of private data: subject, username, first name, last name, middle name, display name,
         * nickname, email, phone number, address, time zone, language, picture URL, website URL, profile URL,
         * gender, birthdate, updated at.
         */
        public ProfileFieldType|int $type,
        /** The stored value, such as the email address. */
        #[SensitiveParameter] public string $value,
        /** Display label for the private data type. */
        public string $label,
        /** Whether the email address is verified. Omitted for all other data types. */
        public ?bool $verified = null,
        /** The email is unverified and the being can't sign in at a browser, so no link can verify it. */
        public ?bool $cannotSignIn = null,
        /**
         * Path for a POST request to send a verification link for an unverified email address. Omitted for
         * other data types or when your roles do not allow it.
         */
        public ?string $verifyUrl = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            type: AnswerValues::intCase(enum: ProfileFieldType::class, value: $answer['type'] ?? null),
            value: AnswerValues::requiredText(value: $answer['value'] ?? null),
            label: AnswerValues::requiredText(value: $answer['label'] ?? null),
            verified: AnswerValues::flag(value: $answer['verified'] ?? null),
            cannotSignIn: AnswerValues::flag(value: $answer['cannot_sign_in'] ?? null),
            verifyUrl: AnswerValues::text(value: $answer['verify_url'] ?? null),
        );
    }
}
