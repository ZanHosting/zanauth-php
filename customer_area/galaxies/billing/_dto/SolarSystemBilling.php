<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\billing\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\galaxies\billing\_enum\BillingAction;
use ZanHosting\ZanAuth\customer_area\galaxies\billing\_enum\SolarSystemBillingStatus;
use ZanHosting\ZanAuth\customer_area\galaxies\billing\_enum\SolarSystemPlan;

/** One of `GalaxyBillingRecord::$solarSystems` (`SolarSystemBilling` in the API document). */
final readonly class SolarSystemBilling
{
    /** @internal */
    public function __construct(
        /** The solar system's ID. */
        public int $solarSystemId,
        /** The solar system's name. */
        public string $displayName,
        /** The solar system's plan: Free, Pro, or Granted. */
        public SolarSystemPlan|int $plan,
        /** Display label for the plan. */
        public string $planLabel,
        /**
         * Billing status of the solar system: current, lapsed after a missed payment, left the subscription
         * with its grace month running, or sign-ins stopped.
         */
        public SolarSystemBillingStatus|int $billingStatus,
        /** Display label for the billing status. */
        public string $billingStatusLabel,
        /** Human-readable summary of the recommended next billing action. */
        public string $nextStep,
        /**
         * Action offered on the subscription page: none, Subscribe, Pay now, Manage (cancel at period end or
         * keep active), or Continue payment (for an unfinished initial payment).
         */
        public BillingAction|int $action,
        /**
         * End of the one-month grace period after a missed payment or leaving the subscription (Unix timestamp
         * in seconds), or null.
         */
        public ?int $gracePeriodEndsAt = null,
        /** When payment stopped or the solar system left the subscription (Unix timestamp in seconds), or null. */
        public ?int $paymentStoppedAt = null,
        /** Whether the solar system is included on the galaxy's ZanAuth subscription. */
        public ?bool $onSubscription = null,
        /** Whether the solar system will leave the subscription at the end of the current paid period. */
        public ?bool $cancelsAtPeriodEnd = null,
        /** When the next bill is due (Unix timestamp in seconds), or null. */
        public ?int $nextBillAt = null,
        /** Display label for the next bill's amount and date, or null. */
        public ?string $nextBillLabel = null,
        /**
         * Monthly price display label: either its locked-in price on the galaxy's subscription or the current
         * price to join.
         */
        public ?string $priceLabel = null,
        /** Whether your roles allow managing this solar system's billing (billing:manage). */
        public ?bool $mayManage = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
            plan: AnswerValues::intCase(enum: SolarSystemPlan::class, value: $answer['plan'] ?? null),
            planLabel: AnswerValues::requiredText(value: $answer['plan_label'] ?? null),
            billingStatus: AnswerValues::intCase(
                enum: SolarSystemBillingStatus::class,
                value: $answer['billing_status'] ?? null,
            ),
            billingStatusLabel: AnswerValues::requiredText(value: $answer['billing_status_label'] ?? null),
            nextStep: AnswerValues::requiredText(value: $answer['next_step'] ?? null),
            action: AnswerValues::intCase(enum: BillingAction::class, value: $answer['action'] ?? null),
            gracePeriodEndsAt: AnswerValues::number(value: $answer['grace_period_ends_at'] ?? null),
            paymentStoppedAt: AnswerValues::number(value: $answer['payment_stopped_at'] ?? null),
            onSubscription: AnswerValues::flag(value: $answer['on_subscription'] ?? null),
            cancelsAtPeriodEnd: AnswerValues::flag(value: $answer['cancels_at_period_end'] ?? null),
            nextBillAt: AnswerValues::number(value: $answer['next_bill_at'] ?? null),
            nextBillLabel: AnswerValues::text(value: $answer['next_bill_label'] ?? null),
            priceLabel: AnswerValues::text(value: $answer['price_label'] ?? null),
            mayManage: AnswerValues::flag(value: $answer['may_manage'] ?? null),
        );
    }
}
