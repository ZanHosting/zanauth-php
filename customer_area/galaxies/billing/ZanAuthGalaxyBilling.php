<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\billing;

use ZanHosting\ZanAuth\customer_area\_dto\CheckoutAnswer;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\galaxies\billing\_dto\GalaxyBillingRecord;
use ZanHosting\ZanAuth\customer_area\GalaxyCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/** Every call of ZanAuth's API about one galaxy's billing. */
final readonly class ZanAuthGalaxyBilling extends GalaxyCalls
{
    /**
     * Cancel the galaxy's subscription at the end of the current billing month. Every solar system in the
     * galaxy then moves to the Free plan.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function cancel(?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: '/billing/cancellation',
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Create a payment link to pay the galaxy's open invoice manually.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function createPaymentLink(?string $idempotencyKey = null): CheckoutAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/billing/payment',
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : CheckoutAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Create a link to save a new payment method for renewals.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function createPaymentMethodLink(?string $idempotencyKey = null): CheckoutAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/billing/payment_method',
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : CheckoutAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Show the galaxy's ZanAuth billing, including its subscription, invoices, and each solar system's
     * plan and next step.
     */
    public function get(): GalaxyBillingRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/billing');
        return $answer instanceof CustomerAreaRefusal ? $answer : GalaxyBillingRecord::fromAnswer(answer: $answer);
    }

    /**
     * Undo the cancellation of the galaxy's subscription. Solar systems that were canceled on their own
     * stay canceled.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function undoCancellation(?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: '/billing/cancellation',
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }
}
