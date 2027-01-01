<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\payment_processors\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthGalaxyPaymentProcessors::list()` answers (`PaymentProcessorsPage` in the API document). */
final readonly class PaymentProcessorsPage
{
    /**
     * @internal
     *
     * @param list<PaymentProcessorLine> $galaxyProcessors
     * @param list<PlatformAccountLine> $platformAccounts
     */
    public function __construct(
        /** The galaxy's ID. */
        public int $galaxyId,
        /** The galaxy's name. */
        public string $galaxyDisplayName,
        /** The galaxy's payment processors, each shared across the solar systems it sells for. */
        public array $galaxyProcessors,
        /** Whether ZanAuth currently supports Stripe payments, allowing a Stripe account to be connected. */
        public bool $stripeOpen,
        /**
         * Whether this galaxy is ZanHosting's own. When true, its solar systems sell through ZanHosting's
         * platform account, and no processor can be added here.
         */
        public bool $ownGalaxy,
        /**
         * ZanHosting's platform accounts that this galaxy's solar systems sell through, one for each payment
         * processor. Empty unless the galaxy is ZanHosting's own.
         */
        public array $platformAccounts,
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
            galaxyProcessors: array_map(
                PaymentProcessorLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['galaxy_processors'] ?? null)),
            ),
            stripeOpen: AnswerValues::requiredFlag(value: $answer['stripe_open'] ?? null),
            ownGalaxy: AnswerValues::requiredFlag(value: $answer['own_galaxy'] ?? null),
            platformAccounts: array_map(
                PlatformAccountLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['platform_accounts'] ?? null)),
            ),
        );
    }
}
