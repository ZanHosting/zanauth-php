<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\plans\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\PaymentProcessorKind;
use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `SellerBillingOverview::$paymentProcessors` (`OfferedProcessorLine` in the API document). */
final readonly class OfferedProcessorLine
{
    /** @internal */
    public function __construct(
        /** Which payment processor this is. */
        public PaymentProcessorKind|int $paymentProcessorKind,
        /** The payment processor's name. */
        public string $paymentProcessorKindLabel,
        /** Whether this payment processor is offered at checkout. */
        public RecordStatus|int $status,
        /** Display label for whether this payment processor is offered at checkout. */
        public string $statusLabel,
        /** The platform fee on each payment, such as 0.60%. */
        public string $feeLabel,
        /**
         * Whether this is ZanHosting's platform account rather than a processor added to the galaxy. Only
         * solar systems in ZanHosting's own galaxy sell through it.
         */
        public bool $platform,
        /**
         * Whether ZanAuth supports payments through this payment processor yet. Unsupported payment processors
         * cannot be connected or offered at checkout.
         */
        public ?bool $open = null,
        /** Whether the payment processor can take payments for you now. */
        public ?bool $ready = null,
        /** What is still needed before this payment processor can accept payments, or null when ready. */
        public ?string $readinessNote = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            paymentProcessorKind: AnswerValues::intCase(
                enum: PaymentProcessorKind::class,
                value: $answer['payment_processor_kind'] ?? null,
            ),
            paymentProcessorKindLabel: AnswerValues::requiredText(
                value: $answer['payment_processor_kind_label'] ?? null,
            ),
            status: AnswerValues::intCase(enum: RecordStatus::class, value: $answer['status'] ?? null),
            statusLabel: AnswerValues::requiredText(value: $answer['status_label'] ?? null),
            feeLabel: AnswerValues::requiredText(value: $answer['fee_label'] ?? null),
            platform: AnswerValues::requiredFlag(value: $answer['platform'] ?? null),
            open: AnswerValues::flag(value: $answer['open'] ?? null),
            ready: AnswerValues::flag(value: $answer['ready'] ?? null),
            readinessNote: AnswerValues::text(value: $answer['readiness_note'] ?? null),
        );
    }
}
