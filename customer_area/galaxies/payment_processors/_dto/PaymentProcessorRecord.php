<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\payment_processors\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\FormChoice;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthGalaxyPaymentProcessors::get()` answers (`PaymentProcessorPage` in the API document). */
final readonly class PaymentProcessorRecord
{
    /**
     * @internal
     *
     * @param list<FormChoice> $solarSystemChoices
     */
    public function __construct(
        /** The galaxy's ID. */
        public int $galaxyId,
        /** The galaxy's name. */
        public string $galaxyDisplayName,
        /**
         * The payment processor's details, including which payment processor it is, enabled status, connected
         * account, and which solar systems it sells for.
         */
        public PaymentProcessorLine $processor,
        /** Whether ZanAuth currently accepts payments through this payment processor. */
        public bool $open,
        /** Display label describing ZanAuth's platform fee on payments processed through this processor. */
        public string $feeLabel,
        /**
         * URL to set up Stripe Tax when the galaxy's Stripe account doesn't have it configured yet (checkouts
         * won't collect tax until then). Null otherwise, or for a processor set up for a single solar system.
         */
        public ?string $taxSetupUrl,
        /** Stripe only: whether checkout also accepts stablecoin payments. */
        public bool $stablecoins,
        /**
         * The galaxy's solar systems this processor can sell for, by name. Empty for a processor set up for a
         * single solar system.
         */
        public array $solarSystemChoices,
        /**
         * Whether the processor's galaxy is ZanHosting's own. When true, the processor sells for none of the
         * galaxy's solar systems and can't be switched on.
         */
        public bool $ownGalaxy,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            processor: PaymentProcessorLine::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['processor'] ?? null,
            )),
            open: AnswerValues::requiredFlag(value: $answer['open'] ?? null),
            feeLabel: AnswerValues::requiredText(value: $answer['fee_label'] ?? null),
            taxSetupUrl: AnswerValues::text(value: $answer['tax_setup_url'] ?? null),
            stablecoins: AnswerValues::requiredFlag(value: $answer['stablecoins'] ?? null),
            solarSystemChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['solar_system_choices'] ?? null)),
            ),
            ownGalaxy: AnswerValues::requiredFlag(value: $answer['own_galaxy'] ?? null),
        );
    }
}
