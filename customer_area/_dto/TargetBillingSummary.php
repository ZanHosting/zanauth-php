<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use function in_array;

/**
 * A target's whole billing summary in ZanAuth, from both sides: what covers it
 * (`planCodes`, the plans it holds now, and `coverages`, each with the
 * buyer it holds it through) and what it buys (`subscriptions`, each
 * still-running subscription it is the buyer of, with every target that
 * covers), its hosted billing page, and `plansOnSale`, the plans it can
 * buy now for itself or for the targets beneath it, empty when none is on
 * sale. `targetId` is null, and the rest empty, when ZanAuth knows no
 * target by that URI.
 */
final readonly class TargetBillingSummary
{
    /**
     * @param list<string> $planCodes Active plan codes covering this target.
     * @param list<TargetCoverage> $coverages
     * @param list<BoughtSubscription> $subscriptions
     * @param list<PlanOnSale> $plansOnSale
     */
    public function __construct(
        public ?int $targetId,
        public string $uri,
        public array $planCodes,
        public array $coverages,
        public array $subscriptions,
        public ?string $billingUrl,
        public array $plansOnSale,
    ) {}

    public function hasPlan(string $planCode): bool
    {
        return in_array(
            needle: $planCode,
            haystack: $this->planCodes,
            strict: true,
        );
    }
}
