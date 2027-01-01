<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `DeletionPreview::$leftRefunds` (`DeletionRefund` in the API document). */
final readonly class DeletionRefund
{
    /** @internal */
    public function __construct(
        /** The amount to refund, written as money. */
        public string $amountLabel,
        /** The payment's page at the payment processor; null when we have no reference for the payment. */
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
            amountLabel: AnswerValues::requiredText(value: $answer['amount_label'] ?? null),
            paymentUrl: AnswerValues::text(value: $answer['payment_url'] ?? null),
        );
    }
}
