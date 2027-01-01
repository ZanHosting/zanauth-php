<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\Currency;
use ZanHosting\ZanAuth\customer_area\_enum\SubscriptionState;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/**
 * One of `TargetBillingSummaryAnswer::$subscriptions` (`TargetBoughtSubscription` in the API
 * document).
 */
final readonly class TargetBoughtSubscription
{
    /**
     * @internal
     *
     * @param list<TargetBoughtCoverage> $covered
     */
    public function __construct(
        /** The subscription's ID. */
        public int $subscriptionId,
        /** The ID of the plan subscribed to. */
        public int $planId,
        /** The plan's display name. */
        public string $planName,
        /**
         * The subscription's current status: awaiting its first payment, active, or past due after a failed
         * payment.
         */
        public SubscriptionState|int $status,
        /**
         * Whether the whole subscription was canceled and ends with the current billing period. When false, it
         * renews.
         */
        public bool $cancelsAtPeriodEnd,
        /** Price per unit for one billing period, in the currency's smallest unit (for example, cents). */
        public int $unitAmount,
        /** The currency of unitAmount, by ISO 4217, such as USD or EUR. */
        public Currency|int $currency,
        /**
         * Every target the subscription covers: the buyer itself for a plan that covers no child targets, or
         * each covered child target.
         */
        public array $covered,
        /** The plan's code, or null if it has none. */
        public ?string $planCode = null,
        /** Unix timestamp when the current billing period ends, or null if no period has started. */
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
            planId: AnswerValues::requiredId(value: $answer['plan_id'] ?? null),
            planName: AnswerValues::requiredText(value: $answer['plan_name'] ?? null),
            status: AnswerValues::intCase(enum: SubscriptionState::class, value: $answer['status'] ?? null),
            cancelsAtPeriodEnd: AnswerValues::requiredFlag(value: $answer['cancels_at_period_end'] ?? null),
            unitAmount: AnswerValues::requiredNumber(value: $answer['unit_amount'] ?? null),
            currency: AnswerValues::intCase(enum: Currency::class, value: $answer['currency'] ?? null),
            covered: array_map(
                TargetBoughtCoverage::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['covered'] ?? null)),
            ),
            planCode: AnswerValues::text(value: $answer['plan_code'] ?? null),
            currentPeriodEnd: AnswerValues::number(value: $answer['current_period_end'] ?? null),
        );
    }
}
