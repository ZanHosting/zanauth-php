<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\target_types\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function is_array;

/** What `ZanAuthTargetTypes::create()` answers (`TargetType` in the API document). */
final readonly class SavedTargetType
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
        /** The target type's name in each language that has words, or null if no language has been set. */
        public ?TargetTypeNameInEachLanguage $displayNameInEachLanguage,
        /** The name in the request's language, or the original name if none exists in that language. */
        public string $displayNameInRequestLanguage,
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
            displayNameInEachLanguage: is_array($answer['display_name_in_each_language'] ?? null)
                ? TargetTypeNameInEachLanguage::fromAnswer(answer: $answer['display_name_in_each_language'])
                : null,
            displayNameInRequestLanguage: AnswerValues::requiredText(
                value: $answer['display_name_in_request_language'] ?? null,
            ),
        );
    }
}
