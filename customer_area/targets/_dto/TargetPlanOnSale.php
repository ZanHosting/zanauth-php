<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\Currency;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `TargetBillingSummaryAnswer::$plansOnSale` (`TargetPlanOnSale` in the API document). */
final readonly class TargetPlanOnSale
{
    /** @internal */
    public function __construct(
        /** The plan's ID. */
        public int $planId,
        /** The plan's display name. */
        public string $planName,
        /**
         * Price of one billing period for one covered target, before tax, in the currency's smallest unit (for
         * example, cents).
         */
        public int $unitAmount,
        /** The currency of unitAmount, by ISO 4217, such as USD or EUR. */
        public Currency|int $currency,
        /** The plan's code, or null if it has none. */
        public ?string $planCode = null,
        /**
         * The code of the target type the plan covers, such as organizations. Null for a plan that covers its
         * buyer.
         */
        public ?string $coveredTargetTypeCode = null,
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
            planName: AnswerValues::requiredText(value: $answer['plan_name'] ?? null),
            unitAmount: AnswerValues::requiredNumber(value: $answer['unit_amount'] ?? null),
            currency: AnswerValues::intCase(enum: Currency::class, value: $answer['currency'] ?? null),
            planCode: AnswerValues::text(value: $answer['plan_code'] ?? null),
            coveredTargetTypeCode: AnswerValues::text(value: $answer['covered_target_type_code'] ?? null),
        );
    }
}
