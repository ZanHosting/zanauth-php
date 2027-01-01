<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `TargetSearchAnswer::$rows` (`TargetEntry` in the API document). */
final readonly class TargetEntry
{
    /** @internal */
    public function __construct(
        /** The target's ID. */
        public int $targetId,
        /** The target's URI, used by your app and included in tokens. */
        public string $uri,
        /** Your app's own id for the target: the part of its URI after the colon. */
        public string $externalId,
        /** The name people see for the target. */
        public string $displayName,
        /** The id of the target type the target is in. */
        public int $targetTypeId,
        /** The display name of the target's target type. */
        public string $targetTypeName,
        /** The id of the target this one is directly beneath. Null for a target in a top-level target type. */
        public ?int $parentTargetId,
        /**
         * The display name of the target this one is directly beneath. Null for a target in a top-level target
         * type.
         */
        public ?string $parentDisplayName,
        /** The page of the target this one is directly beneath. Null for a target in a top-level target type. */
        public ?string $parentPageUrl,
        /**
         * The name of the target this one is directly beneath, with its URI after it in parentheses, so two
         * parents of the same name can be told apart.
         */
        public ?string $parentChoiceLabel,
        /** URL path to the target's detail page. */
        public string $pageUrl,
        /**
         * The target's display name followed by its URI in parentheses, such as Riverside Clinic
         * (organizations:6156). When a target field receives this text, it uses the URI, so it names exactly
         * this target even when two share a name.
         */
        public string $choiceLabel,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            targetId: AnswerValues::requiredId(value: $answer['target_id'] ?? null),
            uri: AnswerValues::requiredText(value: $answer['uri'] ?? null),
            externalId: AnswerValues::requiredText(value: $answer['external_id'] ?? null),
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
            targetTypeId: AnswerValues::requiredId(value: $answer['target_type_id'] ?? null),
            targetTypeName: AnswerValues::requiredText(value: $answer['target_type_name'] ?? null),
            parentTargetId: AnswerValues::id(value: $answer['parent_target_id'] ?? null),
            parentDisplayName: AnswerValues::text(value: $answer['parent_display_name'] ?? null),
            parentPageUrl: AnswerValues::text(value: $answer['parent_page_url'] ?? null),
            parentChoiceLabel: AnswerValues::text(value: $answer['parent_choice_label'] ?? null),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
            choiceLabel: AnswerValues::requiredText(value: $answer['choice_label'] ?? null),
        );
    }
}
