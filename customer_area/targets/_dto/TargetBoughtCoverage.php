<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `TargetBoughtSubscription::$covered` (`TargetBoughtCoverage` in the API document). */
final readonly class TargetBoughtCoverage
{
    /** @internal */
    public function __construct(
        /** The covered target's ID. */
        public int $targetId,
        /** The covered target's URI. */
        public string $targetUri,
        /** Whether the target has the plan now. */
        public bool $active,
        /**
         * Whether the target leaves the subscription when the current billing period ends, because it was
         * canceled on its own or with the whole subscription.
         */
        public bool $endsWithPeriod,
        /**
         * Whether the target was canceled by itself rather than with the whole subscription. Keeping the
         * subscription leaves it canceled.
         */
        public bool $canceledOnItsOwn,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            targetId: AnswerValues::requiredId(value: $answer['target_id'] ?? null),
            targetUri: AnswerValues::requiredText(value: $answer['target_uri'] ?? null),
            active: AnswerValues::requiredFlag(value: $answer['active'] ?? null),
            endsWithPeriod: AnswerValues::requiredFlag(value: $answer['ends_with_period'] ?? null),
            canceledOnItsOwn: AnswerValues::requiredFlag(value: $answer['canceled_on_its_own'] ?? null),
        );
    }
}
