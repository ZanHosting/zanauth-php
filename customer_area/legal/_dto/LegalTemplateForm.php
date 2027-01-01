<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\legal\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\FormChoice;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\legal\_enum\LegalTemplate;
use function array_map;

/** `LegalDocumentRecord::$templateForm` (`LegalTemplateForm` in the API document). */
final readonly class LegalTemplateForm
{
    /**
     * @internal
     *
     * @param list<string> $blanks
     * @param list<FormChoice> $sectionChoices
     */
    public function __construct(
        /** The ZanAuth template this form populates: Terms of Service, Privacy Policy. */
        public LegalTemplate|int $template,
        /** The latest version number of the template that this form populates. */
        public int $versionNumber,
        /** When ZanAuth published this template version, in Unix seconds. */
        public int $publishedAt,
        /** The field names for the placeholder blanks in the template text that this form prompts for. */
        public array $blanks,
        /** The template's optional sections, each with the identifier sent in sections and its display title. */
        public array $sectionChoices,
        /**
         * Initial values for the form: the values used for the document's current version, or for a template
         * not yet enabled, the solar system's name as appName and the galaxy's name as companyName.
         */
        public LegalTemplateBody $values,
        /** URL path where the completed form is submitted. */
        public string $formUrl,
        /** Summary of what ZanAuth changed in this template version. */
        public ?string $changeNote = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            template: AnswerValues::intCase(enum: LegalTemplate::class, value: $answer['template'] ?? null),
            versionNumber: AnswerValues::requiredNumber(value: $answer['version_number'] ?? null),
            publishedAt: AnswerValues::requiredNumber(value: $answer['published_at'] ?? null),
            blanks: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['blanks'] ?? null)),
            sectionChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['section_choices'] ?? null)),
            ),
            values: LegalTemplateBody::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['values'] ?? null,
            )),
            formUrl: AnswerValues::requiredText(value: $answer['form_url'] ?? null),
            changeNote: AnswerValues::text(value: $answer['change_note'] ?? null),
        );
    }
}
