<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\target_types;

use ZanHosting\ZanAuth\_enum\FieldValue;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\DeletionPreview;
use ZanHosting\ZanAuth\customer_area\_dto\SavedTarget;
use ZanHosting\ZanAuth\customer_area\_dto\TargetTypeDeclaration;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanAuth\customer_area\target_types\_dto\SavedTargetType;
use ZanHosting\ZanAuth\customer_area\target_types\_dto\TargetTypeNameInEachLanguage;
use ZanHosting\ZanAuth\customer_area\target_types\_dto\TargetTypeRecord;
use ZanHosting\ZanAuth\customer_area\target_types\_dto\TargetTypeRestoreAnswer;
use ZanHosting\ZanAuth\customer_area\target_types\_dto\TargetTypesAnswer;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use function array_map;

/**
 * Every call of ZanAuth's API about one solar system's target types. For what an app usually needs,
 * take ZanAuthCustomerArea.
 */
final readonly class ZanAuthTargetTypes extends SolarSystemCalls
{
    /**
     * Create a target type
     *
     * @param string $code The code target URIs in this target type start with, such as organizations for organizations:6156. Use lowercase letters, digits and hyphens, starting with a letter. The code cannot change once a target, plan or child target type uses the target type.
     * @param string|null $displayName The target type's name as people see it on pages, such as Organizations. May be omitted when displayNameInEachLanguage is sent.
     * @param TargetTypeNameInEachLanguage|null $displayNameInEachLanguage The target type's name in each language that has words. Required when displayName is not sent. More languages will be added.
     * @param int|null $parentTargetTypeId The target type this one sits beneath, such as Agencies for Organizations. Every target in this target type then needs a parent target. Leave it empty for a top-level target type. It cannot change later.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function create(
        string $code,
        ?string $displayName = null,
        ?TargetTypeNameInEachLanguage $displayNameInEachLanguage = null,
        ?int $parentTargetTypeId = null,
        ?string $idempotencyKey = null,
    ): SavedTargetType|CustomerAreaRefusal {
        $body = ['code' => $code];
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($displayNameInEachLanguage !== null) {
            $body['display_name_in_each_language'] = $displayNameInEachLanguage->toRequest();
        }
        if ($parentTargetTypeId !== null) {
            $body['parent_target_type_id'] = (string)$parentTargetTypeId;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/target_types',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SavedTargetType::fromAnswer(answer: $answer);
    }

    /**
     * Add a target
     *
     * @param string $externalId Your app's own id for the target, such as 6156. It follows the target type's code in the target's URI, as in organizations:6156, and cannot change later.
     * @param string $displayName The target's name as people see it on pages and in role invites, such as Riverside Clinic.
     * @param int|null $parentTargetTypeId The target type of the target this one sits beneath: the target type directly above this one, or one further up.
     * @param string|null $parentTarget The target this one sits beneath, typed by its display name or id. Only a stored target can be chosen.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function createTarget(
        int $targetTypeId,
        string $externalId,
        string $displayName,
        ?int $parentTargetTypeId = null,
        ?string $parentTarget = null,
        ?string $idempotencyKey = null,
    ): SavedTarget|CustomerAreaRefusal {
        $body = ['external_id' => $externalId, 'display_name' => $displayName];
        if ($parentTargetTypeId !== null) {
            $body['parent_target_type_id'] = (string)$parentTargetTypeId;
        }
        if ($parentTarget !== null) {
            $body['parent_target'] = $parentTarget;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/target_types/{$targetTypeId}/targets",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SavedTarget::fromAnswer(answer: $answer);
    }

    /**
     * Declare target types
     *
     * @param list<TargetTypeDeclaration> $targetTypes The target types your app uses. Each one that is missing is created; each one that exists keeps its display name. A target type that exists beneath a different parent is refused.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function declare(array $targetTypes, ?string $idempotencyKey = null): TargetTypesAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: '/target_types',
            body: ['target_types' => array_map(static fn(TargetTypeDeclaration $entry): array => [
                'code' => $entry->code,
                'display_name' => $entry->displayName,
                'parent_code' => $entry->parentCode,
                'roles_looked_up_when_many' => $entry->rolesLookedUpWhenMany,
            ], $targetTypes)],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : TargetTypesAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Delete a target type
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function delete(int $targetTypeId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: "/target_types/{$targetTypeId}",
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Delete a deleted target type permanently
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function deletePermanently(int $targetTypeId, ?string $idempotencyKey = null): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/target_types/permanent_deletion/{$targetTypeId}",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /** Show a target type */
    public function get(int $targetTypeId): TargetTypeRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/target_types/{$targetTypeId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : TargetTypeRecord::fromAnswer(answer: $answer);
    }

    /** List target types */
    public function list(): TargetTypesAnswer|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/target_types');
        return $answer instanceof CustomerAreaRefusal ? $answer : TargetTypesAnswer::fromAnswer(answer: $answer);
    }

    /** What deleting a deleted target type permanently takes with it */
    public function previewPermanentDeletion(int $targetTypeId): DeletionPreview|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::GET,
            path: "/target_types/permanent_deletion/{$targetTypeId}",
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : DeletionPreview::fromAnswer(answer: $answer);
    }

    /**
     * Restore a deleted target type
     *
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function restore(
        int $targetTypeId,
        ?string $idempotencyKey = null,
    ): TargetTypeRestoreAnswer|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/target_types/{$targetTypeId}/restore",
            body: [],
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : TargetTypeRestoreAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Change a target type
     *
     * @param string|null $code A new code for the target type. It can change only while no target, plan or child target type uses the target type. A code that already has an underscore may be sent unchanged. Null leaves it as it is.
     * @param string|null $displayName A new name for the target type as people see it on pages. Null leaves it as it is.
     * @param TargetTypeNameInEachLanguage|FieldValue|null $displayNameInEachLanguage The target type's name in each language that has words. Send the full set; any language you leave out is removed, and null keeps the name while removing its languages. More languages will be added.
     * @param bool|null $rolesLookedUpWhenMany Whether your app looks up the roles that people and machines have on this target type's targets. When true and someone has roles on more than 20 targets in target types set this way, their token lists none of those roles and has a za:held_beneath:<target URI> claim for the nearest target above them instead. When false, every token lists them. Null leaves it as it is.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function update(
        int $targetTypeId,
        ?string $code = null,
        ?string $displayName = null,
        TargetTypeNameInEachLanguage|FieldValue|null $displayNameInEachLanguage = FieldValue::UNCHANGED,
        ?bool $rolesLookedUpWhenMany = null,
        ?string $idempotencyKey = null,
    ): SavedTargetType|CustomerAreaRefusal {
        $body = [];
        if ($code !== null) {
            $body['code'] = $code;
        }
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($displayNameInEachLanguage !== FieldValue::UNCHANGED) {
            $body['display_name_in_each_language'] = $displayNameInEachLanguage === null
                ? null
                : $displayNameInEachLanguage->toRequest();
        }
        if ($rolesLookedUpWhenMany !== null) {
            $body['roles_looked_up_when_many'] = $rolesLookedUpWhenMany;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/target_types/{$targetTypeId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : SavedTargetType::fromAnswer(answer: $answer);
    }
}
