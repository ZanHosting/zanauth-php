<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/**
 * What `ZanAuthTargets::getBillingSummary()` answers (`TargetBillingSummaryAnswer` in the API
 * document).
 */
final readonly class TargetBillingSummaryAnswer
{
    /**
     * @internal
     *
     * @param list<string> $planCodes
     * @param list<TargetCoverageLine> $coverages
     * @param list<TargetBoughtSubscription> $subscriptions
     * @param list<TargetPlanOnSale> $plansOnSale
     */
    public function __construct(
        /** Target URI. */
        public string $uri,
        /** Active plan codes currently covering this target. */
        public array $planCodes,
        /** Detailed coverage records for this target. */
        public array $coverages,
        /**
         * The still-running target plan subscriptions this target is the buyer of, each with every target it
         * covers.
         */
        public array $subscriptions,
        /**
         * The plans this target can buy now, for itself or for the targets beneath it. Empty when nothing is
         * on sale.
         */
        public array $plansOnSale,
        /** Target ID. */
        public ?int $targetId = null,
        /** Hosted billing URL for managing this target's subscription. */
        public ?string $billingUrl = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            uri: AnswerValues::requiredText(value: $answer['uri'] ?? null),
            planCodes: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['plan_codes'] ?? null)),
            coverages: array_map(
                TargetCoverageLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['coverages'] ?? null)),
            ),
            subscriptions: array_map(
                TargetBoughtSubscription::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['subscriptions'] ?? null)),
            ),
            plansOnSale: array_map(
                TargetPlanOnSale::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['plans_on_sale'] ?? null)),
            ),
            targetId: AnswerValues::id(value: $answer['target_id'] ?? null),
            billingUrl: AnswerValues::text(value: $answer['billing_url'] ?? null),
        );
    }
}
