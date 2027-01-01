<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\plans\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\Language;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/**
 * One of `PlanDescriptionInEachLanguage::$values` (`PlanDescriptionInOneLanguage` in the API
 * document).
 */
final readonly class PlanDescriptionInOneLanguage
{
    public function __construct(
        /**
         * The language of these words. May be omitted in a request for the original language. More languages
         * will be added.
         */
        public Language|int|null $language = null,
        /**
         * The words in this language. An empty string removes them, except in the original language when the
         * field is required.
         */
        public ?string $value = null,
        /**
         * Whether the original words changed after these were written. Stays true until these words change or
         * a request marks them as still matching; any value sent in a request is ignored.
         */
        public ?bool $originalIsNewer = null,
        /**
         * Send true when these words still match the original as this request leaves it. Defaults to false if
         * omitted, and is ignored for the original language.
         */
        public ?bool $stillMatchesOriginal = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            language: isset($answer['language'])
                ? AnswerValues::intCase(enum: Language::class, value: $answer['language'])
                : null,
            value: AnswerValues::text(value: $answer['value'] ?? null),
            originalIsNewer: AnswerValues::flag(value: $answer['original_is_newer'] ?? null),
            stillMatchesOriginal: AnswerValues::flag(value: $answer['still_matches_original'] ?? null),
        );
    }
}
