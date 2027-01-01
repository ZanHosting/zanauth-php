<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\plans\subscriptions\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\SubscriptionState;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `SellerSubscriptionSearchAnswer::$rows` (`SellerSubscriptionEntry` in the API document). */
final readonly class SellerSubscriptionEntry
{
    /** @internal */
    public function __construct(
        /** The subscription's ID. */
        public int $subscriptionId,
        /** Who pays for the subscription: the person's username, or the target's name. */
        public string $buyerLabel,
        /** The ID of the plan the subscription is to. */
        public int $planId,
        /** The name of the plan the subscription is to. */
        public string $planDisplayName,
        /**
         * URL path to the page of the plan the subscription is to. It is null for a galaxy's subscription to
         * ZanAuth, whose plan has no page here.
         */
        public ?string $planPageUrl,
        /**
         * The subscription's status: awaiting first payment, active, past due after a failed payment, or
         * ended.
         */
        public SubscriptionState|int $status,
        /** The subscription's status, in words. */
        public string $statusLabel,
        /** What the subscriber pays each billing period, with its currency. */
        public string $amountLabel,
        /**
         * Unix timestamp (in seconds) when the current billing period ends. It is null before the first
         * payment.
         */
        public ?int $currentPeriodEnd,
        /** The date the current billing period ends, in words. It is empty before the first payment. */
        public string $currentPeriodEndLabel,
        /** Whether the subscription is set to end when its current billing period ends instead of renewing. */
        public bool $cancelsAtPeriodEnd,
        /** URL path to the subscription's page. */
        public string $pageUrl,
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
            buyerLabel: AnswerValues::requiredText(value: $answer['buyer_label'] ?? null),
            planId: AnswerValues::requiredId(value: $answer['plan_id'] ?? null),
            planDisplayName: AnswerValues::requiredText(value: $answer['plan_display_name'] ?? null),
            planPageUrl: AnswerValues::text(value: $answer['plan_page_url'] ?? null),
            status: AnswerValues::intCase(enum: SubscriptionState::class, value: $answer['status'] ?? null),
            statusLabel: AnswerValues::requiredText(value: $answer['status_label'] ?? null),
            amountLabel: AnswerValues::requiredText(value: $answer['amount_label'] ?? null),
            currentPeriodEnd: AnswerValues::number(value: $answer['current_period_end'] ?? null),
            currentPeriodEndLabel: AnswerValues::requiredText(value: $answer['current_period_end_label'] ?? null),
            cancelsAtPeriodEnd: AnswerValues::requiredFlag(value: $answer['cancels_at_period_end'] ?? null),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
        );
    }
}
