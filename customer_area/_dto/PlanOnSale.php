<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

/** One plan a target can buy now, for itself or for the targets beneath it, as ZanAuth's billing summary lookup answers it. */
final readonly class PlanOnSale
{
    /**
     * @param int $unitAmount What one period costs for one covered target, before tax, in minor units of its currency.
     * @param int $currencyNumber Its currency, by its ISO 4217 number (840 is the US dollar).
     * @param string|null $coveredTargetTypeCode The code of the target type beneath the buyer's that it covers, such as `organizations`; null for a plan that covers the buyer itself.
     */
    public function __construct(
        public int $planId,
        public ?string $planCode,
        public string $planName,
        public int $unitAmount,
        public int $currencyNumber,
        public ?string $coveredTargetTypeCode,
    ) {}
}
