<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\billing\solar_systems\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\galaxies\billing\_dto\SolarSystemBilling;

/**
 * What `ZanAuthGalaxyBillingSolarSystems::get()` answers (`SolarSystemSubscriptionPage` in the API
 * document).
 */
final readonly class SolarSystemSubscriptionRecord
{
    /** @internal */
    public function __construct(
        /** The galaxy's name. */
        public string $galaxyDisplayName,
        /** The solar system's name. */
        public string $solarSystemDisplayName,
        /** The galaxy's ID. */
        public int $galaxyId,
        /** The solar system's ID. */
        public int $solarSystemId,
        /** Current billing plan, billing status, next action, and primary button details for the solar system. */
        public SolarSystemBilling $billing,
        /** Whether ZanAuth is currently accepting new subscriptions. */
        public bool $subscriptionsOpen,
        /**
         * Whether subscribing adds this solar system to the galaxy's existing paid subscription, prorated for
         * the rest of this month.
         */
        public bool $joinsSubscription,
        /**
         * Formatted prorated amount charged immediately to the saved payment method for the rest of this month
         * when joining the galaxy's paid subscription, or null otherwise.
         */
        public ?string $joinAmountLabel,
        /**
         * Unix timestamp (in seconds) when the galaxy's paid subscription next renews when joining it, or null
         * otherwise.
         */
        public ?int $joinRenewsAt,
        /**
         * Unix timestamp (in seconds) until which this solar system can rejoin its galaxy's subscription at
         * its previous locked price (when different from the current price), or null otherwise.
         */
        public ?int $priceHeldUntil,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            billing: SolarSystemBilling::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['billing'] ?? null,
            )),
            subscriptionsOpen: AnswerValues::requiredFlag(value: $answer['subscriptions_open'] ?? null),
            joinsSubscription: AnswerValues::requiredFlag(value: $answer['joins_subscription'] ?? null),
            joinAmountLabel: AnswerValues::text(value: $answer['join_amount_label'] ?? null),
            joinRenewsAt: AnswerValues::number(value: $answer['join_renews_at'] ?? null),
            priceHeldUntil: AnswerValues::number(value: $answer['price_held_until'] ?? null),
        );
    }
}
