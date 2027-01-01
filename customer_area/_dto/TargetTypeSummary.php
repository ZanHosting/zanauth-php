<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `TargetTypeRecord::$childTargetTypes` (`TargetTypeSummary` in the API document). */
final readonly class TargetTypeSummary
{
    /** @internal */
    public function __construct(
        /** The target type's id. */
        public int $targetTypeId,
        /** The target type's name as people see it on pages, such as Organizations. */
        public string $displayName,
        /** The target type's code, which every URI of its targets starts with, such as organizations. */
        public string $code,
        /** The start of every target URI in this target type: the code and a colon. */
        public string $uriPrefix,
        /** How many target types sit directly beneath this one. */
        public int $childTargetTypeCount,
        /**
         * How many targets the target type has. On a target's page, how many of them are directly beneath that
         * target.
         */
        public int $targetCount,
        /** The target type's page. */
        public string $pageUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            targetTypeId: AnswerValues::requiredId(value: $answer['target_type_id'] ?? null),
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
            code: AnswerValues::requiredText(value: $answer['code'] ?? null),
            uriPrefix: AnswerValues::requiredText(value: $answer['uri_prefix'] ?? null),
            childTargetTypeCount: AnswerValues::requiredNumber(value: $answer['child_target_type_count'] ?? null),
            targetCount: AnswerValues::requiredNumber(value: $answer['target_count'] ?? null),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
        );
    }
}
