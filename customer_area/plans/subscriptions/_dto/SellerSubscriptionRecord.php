<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\plans\subscriptions\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\SubscriptionLine;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthPlanSubscriptions::get()` answers (`SellerSubscriptionPage` in the API document). */
final readonly class SellerSubscriptionRecord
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
        /** The subscription, with its newest invoices. */
        public SubscriptionLine $subscription,
        /**
         * URL path to the page of the plan the subscription is to. It is null for a galaxy's subscription to
         * ZanAuth, whose plan has no page here.
         */
        public ?string $planPageUrl,
        /** Whether the subscription can be ended now. It can until it has ended. */
        public bool $mayEnd,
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
            subscription: SubscriptionLine::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['subscription'] ?? null,
            )),
            planPageUrl: AnswerValues::text(value: $answer['plan_page_url'] ?? null),
            mayEnd: AnswerValues::requiredFlag(value: $answer['may_end'] ?? null),
        );
    }
}
