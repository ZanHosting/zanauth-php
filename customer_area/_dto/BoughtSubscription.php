<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\SubscriptionState;

/** One plan subscription a target is the buyer of, still running, with every target it covers, as ZanAuth's billing summary lookup answers it. */
final readonly class BoughtSubscription
{
    /**
     * @param bool $cancelsAtPeriodEnd It ends with its period, canceled as a whole; otherwise it renews.
     * @param int $unitAmount The price of one of what it counts for one period, in minor units of its currency.
     * @param int $currencyNumber Its currency, by its ISO 4217 number (840 is the US dollar).
     * @param list<BoughtCoverage> $covered
     */
    public function __construct(
        public int $subscriptionId,
        public int $planId,
        public ?string $planCode,
        public string $planName,
        public SubscriptionState|int $state,
        public bool $cancelsAtPeriodEnd,
        public ?int $currentPeriodEnd,
        public int $unitAmount,
        public int $currencyNumber,
        public array $covered,
    ) {}
}
