<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\account\_dto\AccountRecord;
use ZanHosting\ZanAuth\customer_area\account\_dto\AccountSatellites;
use ZanHosting\ZanAuth\customer_area\account\_dto\AccountSignIns;
use ZanHosting\ZanAuth\customer_area\AccountCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/** Every call of ZanAuth's API about the program's own account. */
final readonly class ZanAuthAccount extends AccountCalls
{
    /**
     * Revoke an authorized app and end all of its active sessions.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function deleteSatellite(
        int $satelliteId,
        ?string $idempotencyKey = null,
    ): AccountSatellites|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/satellites/{$satelliteId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : AccountSatellites::fromAnswer(answer: $answer);
    }

    /**
     * Sign the account out of one browser and the apps signed in through it.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function endSignIn(int $signInId, ?string $idempotencyKey = null): AccountSignIns|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/sign_ins/{$signInId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : AccountSignIns::fromAnswer(answer: $answer);
    }

    /**
     * Show the account's details, active sign-ins (sessions), sign-in methods, pending role invites, and
     * authorized apps.
     */
    public function get(): AccountRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '');
        return $answer instanceof CustomerAreaRefusal ? $answer : AccountRecord::fromAnswer(answer: $answer);
    }
}
