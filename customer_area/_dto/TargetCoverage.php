<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\SubscriptionState;

/** One subscription covering a target, bought by the target itself or by one it is within (`buyerTargetUri`), as ZanAuth's billing summary lookup answers it. */
final readonly class TargetCoverage
{
    /**
     * @param bool $endsWithPeriod It leaves when the period ends: canceled on its own, or with the whole subscription.
     * @param bool $canceledOnItsOwn It was canceled by itself: keeping the whole subscription leaves it canceled.
     */
    public function __construct(
        public int $subscriptionId,
        public int $buyerTargetId,
        public string $buyerTargetUri,
        public int $coveredTargetId,
        public string $coveredTargetUri,
        public string $coveredDisplayName,
        public int $planId,
        public ?string $planCode,
        public string $planName,
        public SubscriptionState|int $subscriptionState,
        public bool $active,
        public bool $endsWithPeriod,
        public bool $canceledOnItsOwn,
        public ?int $currentPeriodEnd,
        public string $unitPriceLabel,
    ) {}
}
