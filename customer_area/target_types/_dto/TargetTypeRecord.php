<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\target_types\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\TargetTypeLine;
use ZanHosting\ZanAuth\customer_area\_dto\TargetTypeSummary;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;
use function is_array;

/** What `ZanAuthTargetTypes::get()` answers (`TargetTypePage` in the API document). */
final readonly class TargetTypeRecord
{
    /**
     * @internal
     *
     * @param list<TargetTypeLine> $targetTypesAbove
     * @param list<TargetTypeSummary> $childTargetTypes
     */
    public function __construct(
        /** The galaxy's display name. */
        public string $galaxyDisplayName,
        /** The solar system's display name. */
        public string $solarSystemDisplayName,
        /** The galaxy's id. */
        public int $galaxyId,
        /** The solar system's id. */
        public int $solarSystemId,
        /** The target type's id. */
        public int $targetTypeId,
        /** The target type's name as people see it on pages, such as Organizations. */
        public string $displayName,
        /** The target type's name in each language that has words, or null if no language has been set. */
        public ?TargetTypeNameInEachLanguage $displayNameInEachLanguage,
        /** The name in the request's language, or the original name if none exists in that language. */
        public string $displayNameInRequestLanguage,
        /** The target type's code, which every URI of its targets starts with. */
        public string $code,
        /** The start of every target URI in this target type: the code and a colon. */
        public string $uriPrefix,
        /**
         * Whether your app looks up the roles on this target type's targets when someone has roles on many
         * targets, instead of each token listing them.
         */
        public bool $rolesLookedUpWhenMany,
        /** The target types above this one, nearest first. A new target's parent is in one of them. */
        public array $targetTypesAbove,
        /** The target types directly beneath this one, each with its target count. */
        public array $childTargetTypes,
        /** How many targets the target type has. */
        public int $targetCount,
        /** How many plans are sold to this target type or cover it. */
        public int $planCount,
        /** Whether you may change the target type and add targets to it. */
        public bool $mayWrite,
        /** The id of the target type this one sits beneath. Null for a top-level target type. */
        public ?int $parentTargetTypeId = null,
        /** The display name of the target type this one sits beneath. Null for a top-level target type. */
        public ?string $parentTargetTypeName = null,
        /** The page of the target type this one sits beneath. Null for a top-level target type. */
        public ?string $parentTargetTypeUrl = null,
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
            targetTypeId: AnswerValues::requiredId(value: $answer['target_type_id'] ?? null),
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
            displayNameInEachLanguage: is_array($answer['display_name_in_each_language'] ?? null)
                ? TargetTypeNameInEachLanguage::fromAnswer(answer: $answer['display_name_in_each_language'])
                : null,
            displayNameInRequestLanguage: AnswerValues::requiredText(
                value: $answer['display_name_in_request_language'] ?? null,
            ),
            code: AnswerValues::requiredText(value: $answer['code'] ?? null),
            uriPrefix: AnswerValues::requiredText(value: $answer['uri_prefix'] ?? null),
            rolesLookedUpWhenMany: AnswerValues::requiredFlag(value: $answer['roles_looked_up_when_many'] ?? null),
            targetTypesAbove: array_map(
                TargetTypeLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['target_types_above'] ?? null)),
            ),
            childTargetTypes: array_map(
                TargetTypeSummary::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['child_target_types'] ?? null)),
            ),
            targetCount: AnswerValues::requiredNumber(value: $answer['target_count'] ?? null),
            planCount: AnswerValues::requiredNumber(value: $answer['plan_count'] ?? null),
            mayWrite: AnswerValues::requiredFlag(value: $answer['may_write'] ?? null),
            parentTargetTypeId: AnswerValues::id(value: $answer['parent_target_type_id'] ?? null),
            parentTargetTypeName: AnswerValues::text(value: $answer['parent_target_type_name'] ?? null),
            parentTargetTypeUrl: AnswerValues::text(value: $answer['parent_target_type_url'] ?? null),
        );
    }
}
