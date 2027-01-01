<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\legal\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function is_array;

/** What `ZanAuthLegal::get()` answers (`LegalDocumentPage` in the API document). */
final readonly class LegalDocumentRecord
{
    /** @internal */
    public function __construct(
        /** The galaxy's name. */
        public string $galaxyDisplayName,
        /** The solar system's name. */
        public string $solarSystemDisplayName,
        /** The document's title. */
        public string $title,
        /** The galaxy's ID. */
        public int $galaxyId,
        /** The solar system's ID. */
        public int $solarSystemId,
        /** Whether the caller can edit the document (settings:write). */
        public bool $mayWrite,
        /**
         * The document's details, including its title, type, sign-up presentation, current version, and
         * acceptance count.
         */
        public LegalDocumentLine $document,
        /** The current version's text, as Markdown. */
        public string $text,
        /**
         * Form definition for generating the next version from the latest ZanAuth template, prefilled with the
         * current version's values. Omitted for custom documents.
         */
        public ?LegalTemplateForm $templateForm = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            title: AnswerValues::requiredText(value: $answer['title'] ?? null),
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            mayWrite: AnswerValues::requiredFlag(value: $answer['may_write'] ?? null),
            document: LegalDocumentLine::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['document'] ?? null,
            )),
            text: AnswerValues::requiredText(value: $answer['text'] ?? null),
            templateForm: is_array($answer['template_form'] ?? null)
                ? LegalTemplateForm::fromAnswer(answer: $answer['template_form'])
                : null,
        );
    }
}
