<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `AccountSignIns::$signIns` (`AccountSignIn` in the API document). */
final readonly class AccountSignIn
{
    /**
     * @internal
     *
     * @param list<string> $appNames
     */
    public function __construct(
        /** Identifier of this sign-in, used in the path when signing it out. */
        public int $signInId,
        /** Short browser and operating system name recorded at sign-in, such as "Firefox on macOS". */
        public string $browserLabel,
        /** IP address from which the sign-in was created, or an empty string if unavailable. */
        #[SensitiveParameter] public string $address,
        /** When the browser signed in, in Unix seconds. */
        public int $startedAt,
        /** When the sign-in was last used, in Unix seconds. */
        public int $usedAt,
        /** Display names of apps still signed in through this browser. */
        public array $appNames,
        /** Whether this entry is the browser making the current request. */
        public bool $thisBrowser,
        /** Path to send a DELETE request to sign out this browser. */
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
            appNames: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['app_names'] ?? null)),
            thisBrowser: AnswerValues::requiredFlag(value: $answer['this_browser'] ?? null),
            endUrl: AnswerValues::requiredText(value: $answer['end_url'] ?? null),
        );
    }
}
