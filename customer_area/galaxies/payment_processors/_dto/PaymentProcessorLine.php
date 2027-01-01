<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\payment_processors\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\PaymentProcessorKind;
use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** `PaymentProcessorRecord::$processor` (`PaymentProcessorLine` in the API document). */
final readonly class PaymentProcessorLine
{
    /**
     * @internal
     *
     * @param list<int> $solarSystemIds
     */
    public function __construct(
        /** The payment processor's ID. */
        public int $processorId,
        /** Which payment processor this is. */
        public PaymentProcessorKind|int $paymentProcessorKind,
        /** Display name of the payment processor. */
        public string $paymentProcessorKindLabel,
        /**
         * Whether this galaxy-level processor sells for all solar systems in the galaxy (including future
         * ones), rather than only selected solar systems.
         */
        public bool $allSolarSystems,
        /** IDs of the solar systems this processor currently sells for. */
        public array $solarSystemIds,
        /** Display label describing which solar systems this processor sells for. */
        public string $soldForLabel,
        /** Whether the payment processor is enabled. */
        public RecordStatus|int $status,
        /** Display label for the payment processor's enabled status. */
        public string $statusLabel,
        /** Whether an account with the payment processor is connected. */
        public bool $connected,
        /** Whether the connected account is ready to accept payments. */
        public bool $ready,
        /** Display label describing the connected account's readiness status. */
        public string $readinessLabel,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            processorId: AnswerValues::requiredId(value: $answer['processor_id'] ?? null),
            paymentProcessorKind: AnswerValues::intCase(
                enum: PaymentProcessorKind::class,
                value: $answer['payment_processor_kind'] ?? null,
            ),
            paymentProcessorKindLabel: AnswerValues::requiredText(
                value: $answer['payment_processor_kind_label'] ?? null,
            ),
            allSolarSystems: AnswerValues::requiredFlag(value: $answer['all_solar_systems'] ?? null),
            solarSystemIds: AnswerValues::ids(value: AnswerValues::requiredArray(
                value: $answer['solar_system_ids'] ?? null,
            )),
            soldForLabel: AnswerValues::requiredText(value: $answer['sold_for_label'] ?? null),
            status: AnswerValues::intCase(enum: RecordStatus::class, value: $answer['status'] ?? null),
            statusLabel: AnswerValues::requiredText(value: $answer['status_label'] ?? null),
            connected: AnswerValues::requiredFlag(value: $answer['connected'] ?? null),
            ready: AnswerValues::requiredFlag(value: $answer['ready'] ?? null),
            readinessLabel: AnswerValues::requiredText(value: $answer['readiness_label'] ?? null),
        );
    }
}
