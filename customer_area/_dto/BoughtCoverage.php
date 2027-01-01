<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/** One target a bought subscription covers: its buyer, for a plan that covers no children, or one of the buyer's children. */
final readonly class BoughtCoverage
{
    /**
     * @param bool $active It holds the plan now.
     * @param bool $endsWithPeriod It leaves when the period ends: canceled on its own, or with the whole subscription.
     * @param bool $canceledOnItsOwn It was canceled by itself: keeping the whole subscription leaves it canceled.
     */
    public function __construct(
        public int $targetId,
        public string $targetUri,
        public bool $active,
        public bool $endsWithPeriod,
        public bool $canceledOnItsOwn,
    ) {}
}
