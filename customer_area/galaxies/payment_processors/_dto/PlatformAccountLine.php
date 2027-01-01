<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\payment_processors\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\PaymentProcessorKind;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** One of `PaymentProcessorsPage::$platformAccounts` (`PlatformAccountLine` in the API document). */
final readonly class PlatformAccountLine
{
    /**
     * @internal
     *
     * @param list<PlatformSolarSystemLine> $solarSystems
     */
    public function __construct(
        /** The payment processor of the platform account. */
        public PaymentProcessorKind|int $paymentProcessorKind,
        /** The platform account's name as the page shows it, such as "ZanHosting's platform Stripe account". */
        public string $platformAccountName,
        /**
         * The galaxy's solar systems that sell through the account, other than ZanAuth's own, each with
         * whether it offers the account at checkout.
         */
        public array $solarSystems,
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
            platformAccountName: AnswerValues::requiredText(value: $answer['platform_account_name'] ?? null),
            solarSystems: array_map(
                PlatformSolarSystemLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['solar_systems'] ?? null)),
            ),
        );
    }
}
