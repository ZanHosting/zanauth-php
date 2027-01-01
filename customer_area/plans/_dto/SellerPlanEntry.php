<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\plans\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\plans\_enum\BuyerKind;

/** One of `SellerPlanSearchAnswer::$rows` (`SellerPlanEntry` in the API document). */
final readonly class SellerPlanEntry
{
    /** @internal */
    public function __construct(
        /** The plan's ID. */
        public int $planId,
        /** The plan's name. */
        public string $displayName,
        /** The code your app uses for the plan. It is null when the plan has none. */
        public ?string $code,
        /** Who buys the plan: people, each for themselves, or a target type. */
        public BuyerKind|int $buyerKind,
        /** Who buys the plan, in words. */
        public string $soldToLabel,
        /** The plan's price and how often it is paid, in words. */
        public string $priceLabel,
        /** Whether new subscribers can buy the plan: enabled or disabled. */
        public RecordStatus|int $status,
        /**
         * Whether new subscribers can buy the plan, in words. A plan sold to a target type is off sale until
         * the target type that buys it is chosen. Once someone has paid for such a plan, that target type can
         * no longer be chosen, and the plan is not available.
         */
        public string $availabilityLabel,
        /**
         * How many subscriptions to the plan are running now, including those whose renewal payment failed and
         * is being tried again.
         */
        public int $currentSubscriberCount,
        /** URL path to the plan's page. */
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
            planId: AnswerValues::requiredId(value: $answer['plan_id'] ?? null),
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
            code: AnswerValues::text(value: $answer['code'] ?? null),
            buyerKind: AnswerValues::intCase(enum: BuyerKind::class, value: $answer['buyer_kind'] ?? null),
            soldToLabel: AnswerValues::requiredText(value: $answer['sold_to_label'] ?? null),
            priceLabel: AnswerValues::requiredText(value: $answer['price_label'] ?? null),
            status: AnswerValues::intCase(enum: RecordStatus::class, value: $answer['status'] ?? null),
            availabilityLabel: AnswerValues::requiredText(value: $answer['availability_label'] ?? null),
            currentSubscriberCount: AnswerValues::requiredNumber(value: $answer['current_subscriber_count'] ?? null),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
        );
    }
}
