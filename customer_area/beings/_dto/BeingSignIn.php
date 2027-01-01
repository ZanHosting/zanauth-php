<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `BeingSignIns::$signIns` (`BeingSignIn` in the API document). */
final readonly class BeingSignIn
{
    /** @internal */
    public function __construct(
        /** Identifier of this sign-in, used in the path when ending it. */
        public int $signInId,
        /** Short browser and operating system name recorded at sign-in, such as "Firefox on macOS". */
        public string $browserLabel,
        /** IP address from which the sign-in was created, or an empty string if unavailable. */
        #[SensitiveParameter] public string $address,
        /** When the browser signed in, in Unix seconds. */
        public int $startedAt,
        /** When the sign-in was last used, in Unix seconds. */
        public int $usedAt,
        /** Comma-separated names of apps still signed in through this browser, or an empty string when none. */
        public string $appsLabel,
        /**
         * Console path to send a DELETE request to end this sign-in, or an empty string if the caller cannot
         * manage sign-in methods.
         */
        public string $endUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            signInId: AnswerValues::requiredId(value: $answer['sign_in_id'] ?? null),
            browserLabel: AnswerValues::requiredText(value: $answer['browser_label'] ?? null),
            address: AnswerValues::requiredText(value: $answer['address'] ?? null),
            startedAt: AnswerValues::requiredNumber(value: $answer['started_at'] ?? null),
            usedAt: AnswerValues::requiredNumber(value: $answer['used_at'] ?? null),
            appsLabel: AnswerValues::requiredText(value: $answer['apps_label'] ?? null),
            endUrl: AnswerValues::requiredText(value: $answer['end_url'] ?? null),
        );
    }
}
