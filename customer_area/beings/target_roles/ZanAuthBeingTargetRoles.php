<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\target_roles;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\beings\target_roles\_dto\BeingTargetRolesAnswer;
use ZanHosting\ZanAuth\customer_area\beings\target_roles\_dto\BeingTargetRolesRemovalAnswer;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about the target roles of one solar system's beings. For what an app
 * usually needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthBeingTargetRoles extends SolarSystemCalls
{
    /**
     * Look up a being's roles on specific targets
     *
     * @param list<string> $targetUris Target URIs to look up, from 1 to 200, such as key-rings:487468209130172416.
     */
    public function list(int $beingId, array $targetUris): BeingTargetRolesAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/target_roles/search",
            body: ['target_uris' => $targetUris],
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : BeingTargetRolesAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Remove a being's roles within a target
     *
     * @param string $targetUri URI of the target whose roles are removed, such as organizations:487468209130172416. Roles on every target beneath it are removed too.
     * @param bool|null $withTargetItself Whether to also remove the roles and role invites on the target itself. Defaults to true. Set it to false to remove only those on the targets beneath it.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function remove(
        int $beingId,
        string $targetUri,
        ?bool $withTargetItself = null,
        ?string $idempotencyKey = null,
    ): BeingTargetRolesRemovalAnswer|CustomerAreaRefusal {
        $body = ['target_uri' => $targetUri];
        if ($withTargetItself !== null) {
            $body['with_target_itself'] = $withTargetItself;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/target_roles/removal",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : BeingTargetRolesRemovalAnswer::fromAnswer(answer: $answer);
    }
}
