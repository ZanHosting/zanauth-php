<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\try_sign_in;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\planets\try_sign_in\_dto\TrySignInAnswer;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about the try sign in of one solar system's planets. For what an app
 * usually needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthPlanetTrySignIn extends SolarSystemCalls
{
    /**
     * Add a safe return address seen during a live sign-in test
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function addRedirectUri(int $planetId, ?string $idempotencyKey = null): TrySignInAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/planets/{$planetId}/try_sign_in/redirect_uri",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : TrySignInAnswer::fromAnswer(answer: $answer);
    }

    /** Check a live sign-in test */
    public function get(int $planetId): TrySignInAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/planets/{$planetId}/try_sign_in");
        return $answer instanceof CustomerAreaRefusal ? $answer : TrySignInAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Start a live sign-in test
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function start(int $planetId, ?string $idempotencyKey = null): TrySignInAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/planets/{$planetId}/try_sign_in",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : TrySignInAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Stop a live sign-in test
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function stop(int $planetId, ?string $idempotencyKey = null): TrySignInAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/planets/{$planetId}/try_sign_in",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : TrySignInAnswer::fromAnswer(answer: $answer);
    }
}
