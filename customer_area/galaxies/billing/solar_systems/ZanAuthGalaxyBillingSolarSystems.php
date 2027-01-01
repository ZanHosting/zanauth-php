<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\billing\solar_systems;

use ZanHosting\ZanAuth\customer_area\_dto\CheckoutAnswer;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\galaxies\billing\solar_systems\_dto\SolarSystemSubscriptionRecord;
use ZanHosting\ZanAuth\customer_area\GalaxyCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/** Every call of ZanAuth's API about the solar systems of one galaxy's billing. */
final readonly class ZanAuthGalaxyBillingSolarSystems extends GalaxyCalls
{
    /**
     * Cancel the solar system's subscription at the end of the month paid for. It then moves to the Free
     * plan, with a one-month grace period if it is over the Free plan's limits.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function cancel(int $solarSystemId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: "/billing/solar_systems/{$solarSystemId}/cancellation",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /** Show the solar system's ZanAuth subscription, including its plan, billing status, and next steps. */
    public function get(int $solarSystemId): SolarSystemSubscriptionRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/billing/solar_systems/{$solarSystemId}");
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : SolarSystemSubscriptionRecord::fromAnswer(answer: $answer);
    }

    /**
     * Subscribe the solar system to ZanAuth or pay an outstanding balance. Returns a payment link, or
     * redirects to the subscription page if paid immediately.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function subscribe(int $solarSystemId, ?string $idempotencyKey = null): CheckoutAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/billing/solar_systems/{$solarSystemId}",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : CheckoutAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Undo a scheduled solar system subscription cancellation.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function undoCancellation(int $solarSystemId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/billing/solar_systems/{$solarSystemId}/cancellation",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }
}
