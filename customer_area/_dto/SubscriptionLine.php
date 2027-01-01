<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\PlanKind;
use ZanHosting\ZanAuth\customer_area\_enum\SubscriptionState;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function is_array;

/** `GalaxyBillingRecord::$subscription` (`SubscriptionLine` in the API document). */
final readonly class SubscriptionLine
{
    /**
     * @internal
     *
     * @param list<InvoiceLine>|null $invoices
     */
    public function __construct(
        /** The subscription's ID. */
        public int $subscriptionId,
        /** Display name of the subscribed plan. */
        public string $planName,
        /**
         * Current subscription status: awaiting first payment, active, past due after a failed payment, or
         * ended.
         */
        public SubscriptionState|int $status,
        /** Human-readable subscription status label. */
        public string $statusLabel,
        /**
         * Billing model for the plan: recurring, fixed-term one-time payment, or permanent one-time purchase.
         * Only recurring subscriptions allow changing payment methods or canceling at period end; permanent
         * plans cancel immediately, and fixed-term plans expire when their term ends.
         */
        public PlanKind|int $kind,
        /** Number of plan units covered by this subscription. */
        public int $quantity,
        /** Formatted price per billing period, including currency. */
        public string $amountLabel,
        /** Display name of the payment processor processing this subscription. */
        public string $paymentProcessorKindLabel,
        /** Display label for the subscriber. */
        public ?string $buyerLabel = null,
        /** Unix timestamp (in seconds) when the current billing period ends and the next payment is due. */
        public ?int $currentPeriodEnd = null,
        /**
         * Whether the subscription is set to cancel at the end of the current billing period instead of
         * renewing.
         */
        public ?bool $cancelsAtPeriodEnd = null,
        /**
         * Display label for the saved payment method used for renewals, such as a card brand and last four
         * digits.
         */
        public ?string $methodLabel = null,
        /** Unix timestamp (in seconds) when a renewal payment first failed, or null if payments are succeeding. */
        public ?int $paymentFailedAt = null,
        /**
         * Unix timestamp (in seconds) of the next scheduled collection attempt for a failed payment or unpaid
         * platform fees.
         */
        public ?int $nextAttemptAt = null,
        /** Whether this subscription has an outstanding balance that can be paid now. */
        public ?bool $mayPay = null,
        /** Whether the subscription keeps its original price while active, even if the plan's price changes. */
        public ?bool $priceLocked = null,
        /**
         * Unix timestamp (in seconds) until which an ended subscription can be restarted at its previous
         * price, or null if not applicable.
         */
        public ?int $restartableUntil = null,
        /** Most recent invoices for this subscription, ordered newest first. */
        public ?array $invoices = null,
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
            planName: AnswerValues::requiredText(value: $answer['plan_name'] ?? null),
            status: AnswerValues::intCase(enum: SubscriptionState::class, value: $answer['status'] ?? null),
            statusLabel: AnswerValues::requiredText(value: $answer['status_label'] ?? null),
            kind: AnswerValues::intCase(enum: PlanKind::class, value: $answer['kind'] ?? null),
            quantity: AnswerValues::requiredNumber(value: $answer['quantity'] ?? null),
            amountLabel: AnswerValues::requiredText(value: $answer['amount_label'] ?? null),
            paymentProcessorKindLabel: AnswerValues::requiredText(
                value: $answer['payment_processor_kind_label'] ?? null,
            ),
            buyerLabel: AnswerValues::text(value: $answer['buyer_label'] ?? null),
            currentPeriodEnd: AnswerValues::number(value: $answer['current_period_end'] ?? null),
            cancelsAtPeriodEnd: AnswerValues::flag(value: $answer['cancels_at_period_end'] ?? null),
            methodLabel: AnswerValues::text(value: $answer['method_label'] ?? null),
            paymentFailedAt: AnswerValues::number(value: $answer['payment_failed_at'] ?? null),
            nextAttemptAt: AnswerValues::number(value: $answer['next_attempt_at'] ?? null),
            mayPay: AnswerValues::flag(value: $answer['may_pay'] ?? null),
            priceLocked: AnswerValues::flag(value: $answer['price_locked'] ?? null),
            restartableUntil: AnswerValues::number(value: $answer['restartable_until'] ?? null),
            invoices: is_array($answer['invoices'] ?? null)
                ? array_map(InvoiceLine::fromAnswer(...), AnswerValues::list(value: $answer['invoices']))
                : null,
        );
    }
}
