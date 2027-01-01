<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\permissions;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\DeletionPreview;
use ZanHosting\ZanAuth\customer_area\planets\permissions\_dto\PermissionName;
use ZanHosting\ZanAuth\customer_area\planets\permissions\_dto\PermissionRecord;
use ZanHosting\ZanAuth\customer_area\planets\permissions\_dto\PermissionRestoreAnswer;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about the permissions of one solar system's planets. For what an app
 * usually needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthPlanetPermissions extends SolarSystemCalls
{
    /**
     * Delete a permission.
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $planetId, int $permissionId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/planets/{$planetId}/permissions/{$permissionId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Delete a deleted permission permanently
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function deletePermanently(
        int $planetId,
        int $permissionId,
        ?string $idempotencyKey = null,
    ): ?CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/planets/{$planetId}/permissions/permanent_deletion/{$permissionId}",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /** Show a permission and its resource. */
    public function get(int $planetId, int $permissionId): PermissionRecord|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::GET,
            path: "/planets/{$planetId}/permissions/{$permissionId}",
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : PermissionRecord::fromAnswer(answer: $answer);
    }

    /** What deleting a deleted permission permanently takes with it */
    public function previewPermanentDeletion(int $planetId, int $permissionId): DeletionPreview|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::GET,
            path: "/planets/{$planetId}/permissions/permanent_deletion/{$permissionId}",
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : DeletionPreview::fromAnswer(answer: $answer);
    }

    /**
     * Restore a deleted permission
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function restore(
        int $planetId,
        int $permissionId,
        ?string $idempotencyKey = null,
    ): PermissionRestoreAnswer|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/planets/{$planetId}/permissions/{$permissionId}/restore",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : PermissionRestoreAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Rename a permission's action.
     *
     * @param string|null $action Letters, digits, _ and -. Null leaves it as it is.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function update(
        int $planetId,
        int $permissionId,
        ?string $action = null,
        ?string $idempotencyKey = null,
    ): PermissionName|CustomerAreaRefusal {
        $body = [];
        if ($action !== null) {
            $body['action'] = $action;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/planets/{$planetId}/permissions/{$permissionId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : PermissionName::fromAnswer(answer: $answer);
    }
}
