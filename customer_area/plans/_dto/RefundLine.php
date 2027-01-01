<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\plans\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\plans\_enum\RefundStatus;

/** One of `SellerBillingOverview::$refunds` (`RefundLine` in the API document). */
final readonly class RefundLine
{
    /** @internal */
    public function __construct(
        /** The ID of the payment being sent back. */
        public int $chargeId,
        /** Who made the payment, as the page names them. */
        public string $buyerLabel,
        /** The amount being sent back, written as money. */
        public string $amountLabel,
        /** Why the payment is being sent back, in words. */
        public string $reasonLabel,
        /** How far the refund has come: not asked for yet, asked for, refunded, or the seller has to act. */
        public RefundStatus|int $status,
        /** The refund's status in words. */
        public string $statusLabel,
        /**
         * The payment's page at the payment processor, given where the seller has to send the payment back
         * themselves; otherwise null.
         */
        public ?string $paymentUrl = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            chargeId: AnswerValues::requiredId(value: $answer['charge_id'] ?? null),
            buyerLabel: AnswerValues::requiredText(value: $answer['buyer_label'] ?? null),
            amountLabel: AnswerValues::requiredText(value: $answer['amount_label'] ?? null),
            reasonLabel: AnswerValues::requiredText(value: $answer['reason_label'] ?? null),
            status: AnswerValues::intCase(enum: RefundStatus::class, value: $answer['status'] ?? null),
            statusLabel: AnswerValues::requiredText(value: $answer['status_label'] ?? null),
            paymentUrl: AnswerValues::text(value: $answer['payment_url'] ?? null),
        );
    }
}
