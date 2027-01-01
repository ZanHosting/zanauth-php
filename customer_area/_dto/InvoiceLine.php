<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\InvoiceStatus;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `SubscriptionLine::$invoices` (`InvoiceLine` in the API document). */
final readonly class InvoiceLine
{
    /** @internal */
    public function __construct(
        /** The invoice's ID. */
        public int $invoiceId,
        /** A human-readable description of what the invoice is for. */
        public string $description,
        /** The amount, with its currency, such as 12.00 USD. */
        public string $amountLabel,
        /** Whether the invoice is open, paid or void. */
        public InvoiceStatus|int $status,
        /** Human-readable display label for the invoice status. */
        public string $statusLabel,
        /**
         * Human-readable reason the invoice was created: initial period, renewal, mid-period addition, or
         * platform fees.
         */
        public string $reasonLabel,
        /** End of the billing period covered by the invoice, in Unix seconds. */
        public int $periodEnd,
        /** Whether what was paid for this invoice is being sent back, or has been. */
        public bool $refunded,
        /** When the invoice was paid, in Unix seconds, or null if unpaid. */
        public ?int $paidAt = null,
        /** URL to the payment processor's copy of the invoice, when available. */
        public ?string $paymentProcessorInvoiceUrl = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            invoiceId: AnswerValues::requiredId(value: $answer['invoice_id'] ?? null),
            description: AnswerValues::requiredText(value: $answer['description'] ?? null),
            amountLabel: AnswerValues::requiredText(value: $answer['amount_label'] ?? null),
            status: AnswerValues::intCase(enum: InvoiceStatus::class, value: $answer['status'] ?? null),
            statusLabel: AnswerValues::requiredText(value: $answer['status_label'] ?? null),
            reasonLabel: AnswerValues::requiredText(value: $answer['reason_label'] ?? null),
            periodEnd: AnswerValues::requiredNumber(value: $answer['period_end'] ?? null),
            refunded: AnswerValues::requiredFlag(value: $answer['refunded'] ?? null),
            paidAt: AnswerValues::number(value: $answer['paid_at'] ?? null),
            paymentProcessorInvoiceUrl: AnswerValues::text(value: $answer['payment_processor_invoice_url'] ?? null),
        );
    }
}
