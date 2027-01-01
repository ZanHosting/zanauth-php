<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\billing\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\SubscriptionLine;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function is_array;

/** What `ZanAuthGalaxyBilling::get()` answers (`GalaxyBillingPage` in the API document). */
final readonly class GalaxyBillingRecord
{
    /**
     * @internal
     *
     * @param list<SolarSystemBilling> $solarSystems
     * @param list<string> $feesOwed
     */
    public function __construct(
        /** The galaxy's ID. */
        public int $galaxyId,
        /** The galaxy's name. */
        public string $galaxyDisplayName,
        /** ZanAuth's current monthly price for a solar system that joins the galaxy's subscription now. */
        public string $priceLabel,
        /** Each of the galaxy's solar systems, with its plan and billing status. */
        public array $solarSystems,
        /** Platform fees on your own sales that haven't been billed yet, one line per currency. */
        public array $feesOwed,
        /** Whether ZanAuth is currently accepting subscriptions. */
        public bool $subscriptionsOpen,
        /** The galaxy's ZanAuth subscription once its first payment is made, or null until then. */
        public ?SubscriptionLine $subscription = null,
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
            priceLabel: AnswerValues::requiredText(value: $answer['price_label'] ?? null),
            solarSystems: array_map(
                SolarSystemBilling::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['solar_systems'] ?? null)),
            ),
            feesOwed: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['fees_owed'] ?? null)),
            subscriptionsOpen: AnswerValues::requiredFlag(value: $answer['subscriptions_open'] ?? null),
            subscription: is_array($answer['subscription'] ?? null)
                ? SubscriptionLine::fromAnswer(answer: $answer['subscription'])
                : null,
        );
    }
}
