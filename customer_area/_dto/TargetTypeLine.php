<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `BeingRecord::$targetTypes` (`TargetTypeLine` in the API document). */
final readonly class TargetTypeLine
{
    /** @internal */
    public function __construct(
        /** The target type's id. */
        public int $targetTypeId,
        /** The target type's code, which every URI of its targets starts with, such as organizations. */
        public string $code,
        /** The target type's name as people see it on pages, such as Organizations. */
        public string $displayName,
        /**
         * The id of the target type this one sits beneath. Every target in this target type is beneath a
         * target of that target type or of one above it. Null for a top-level target type.
         */
        public ?int $parentTargetTypeId,
        /**
         * The start of every target URI in this target type: the code and a colon. The app's own id for the
         * target follows it, as in organizations:6156.
         */
        public string $uriPrefix,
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
            code: AnswerValues::requiredText(value: $answer['code'] ?? null),
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
            parentTargetTypeId: AnswerValues::id(value: $answer['parent_target_type_id'] ?? null),
            uriPrefix: AnswerValues::requiredText(value: $answer['uri_prefix'] ?? null),
        );
    }
}
