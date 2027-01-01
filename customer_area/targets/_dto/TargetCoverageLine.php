<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\SubscriptionState;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `TargetBillingSummaryAnswer::$coverages` (`TargetCoverageLine` in the API document). */
final readonly class TargetCoverageLine
{
    /** @internal */
    public function __construct(
        /** Subscription ID. */
        public int $subscriptionId,
        /** Target ID that owns the subscription. */
        public int $buyerTargetId,
        /** Target URI that owns the subscription. */
        public string $buyerTargetUri,
        /** Covered target ID. */
        public int $coveredTargetId,
        /** Covered target URI. */
        public string $coveredTargetUri,
        /** Covered target display name. */
        public string $coveredDisplayName,
        /** Plan ID. */
        public int $planId,
        /** Plan display name. */
        public string $planName,
        /** Current status of the subscription. */
        public SubscriptionState|int $subscriptionStatus,
        /** Whether coverage is currently active. */
        public bool $active,
        /** Whether this target is set to leave the subscription at the end of the billing period. */
        public bool $endsWithPeriod,
        /**
         * Whether this target was canceled by itself rather than with the whole subscription. Keeping the
         * subscription leaves it canceled.
         */
        public bool $canceledOnItsOwn,
        /**
         * Whether removing this target ends the whole subscription at once. True when it's the last target
         * staying on the subscription and the last payment failed. Otherwise the subscription goes on, or ends
         * with the period already paid for.
         */
        public bool $removingEndsSubscriptionNow,
        /** Formatted unit price for this covered target. */
        public string $unitPriceLabel,
        /** Plan code. */
        public ?string $planCode = null,
        /** Unix timestamp when the current billing period ends. */
        public ?int $currentPeriodEnd = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            subscriptionId: AnswerValues::requiredId(value: $answer['subscription_id'] ?? null),
            buyerTargetId: AnswerValues::requiredId(value: $answer['buyer_target_id'] ?? null),
            buyerTargetUri: AnswerValues::requiredText(value: $answer['buyer_target_uri'] ?? null),
            coveredTargetId: AnswerValues::requiredId(value: $answer['covered_target_id'] ?? null),
            coveredTargetUri: AnswerValues::requiredText(value: $answer['covered_target_uri'] ?? null),
            coveredDisplayName: AnswerValues::requiredText(value: $answer['covered_display_name'] ?? null),
            planId: AnswerValues::requiredId(value: $answer['plan_id'] ?? null),
            planName: AnswerValues::requiredText(value: $answer['plan_name'] ?? null),
            subscriptionStatus: AnswerValues::intCase(
                enum: SubscriptionState::class,
                value: $answer['subscription_status'] ?? null,
            ),
            active: AnswerValues::requiredFlag(value: $answer['active'] ?? null),
            endsWithPeriod: AnswerValues::requiredFlag(value: $answer['ends_with_period'] ?? null),
            canceledOnItsOwn: AnswerValues::requiredFlag(value: $answer['canceled_on_its_own'] ?? null),
            removingEndsSubscriptionNow: AnswerValues::requiredFlag(
                value: $answer['removing_ends_subscription_now'] ?? null,
            ),
            unitPriceLabel: AnswerValues::requiredText(value: $answer['unit_price_label'] ?? null),
            planCode: AnswerValues::text(value: $answer['plan_code'] ?? null),
            currentPeriodEnd: AnswerValues::number(value: $answer['current_period_end'] ?? null),
        );
    }
}
