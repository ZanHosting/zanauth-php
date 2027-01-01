<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\legal\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_enum\LegalPresentation;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function is_array;

/** `LegalTemplateForm::$values` (`LegalTemplateBody` in the API document). */
final readonly class LegalTemplateBody
{
    /**
     * @internal
     *
     * @param list<string>|null $sections
     */
    public function __construct(
        /** The company that offers the app, or your own name. */
        public ?string $companyName = null,
        /**
         * The name of your app or service as it will appear in the document. Can be left empty only if none of
         * the included sections reference it.
         */
        public ?string $appName = null,
        /** One or two sentences, written the way they should read in the document. */
        public ?string $appDescription = null,
        /** Where your users can reach you. */
        #[SensitiveParameter] public ?string $contactEmail = null,
        /** Optional, on one line. If you leave it empty, the document won't show an address. */
        public ?string $companyAddress = null,
        /**
         * The law that governs your terms, written to follow the words "the laws of", such as "England and
         * Wales" or "the State of Delaware, USA".
         */
        public ?string $governingLaw = null,
        /** The youngest age, in years, at which someone may use your app. */
        public ?int $minimumAge = null,
        /** Select each section that applies to your app. Unselected sections are excluded from the document. */
        public ?array $sections = null,
        /**
         * How people agree to this document at sign-up: in the sentence above the sign-up button, or with a
         * checkbox they must check. A privacy policy is always linked as a notice.
         */
        public LegalPresentation|int|null $presentation = null,
        /**
         * If yes, existing users must accept it the next time they sign in. New users accept it when they sign
         * up either way.
         */
        public ?bool $mustAccept = null,
        /**
         * One or two sentences. People who are asked to accept the new version see this, and it also appears
         * in the list of versions.
         */
        public ?string $changeNote = null,
        /**
         * Must be true to enable a template: you understand that our templates are a starting point and not
         * legal advice. It is not stored, and publishing a later version ignores it.
         */
        public ?bool $acceptsNotLegalAdvice = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            companyName: AnswerValues::text(value: $answer['company_name'] ?? null),
            appName: AnswerValues::text(value: $answer['app_name'] ?? null),
            appDescription: AnswerValues::text(value: $answer['app_description'] ?? null),
            contactEmail: AnswerValues::text(value: $answer['contact_email'] ?? null),
            companyAddress: AnswerValues::text(value: $answer['company_address'] ?? null),
            governingLaw: AnswerValues::text(value: $answer['governing_law'] ?? null),
            minimumAge: AnswerValues::number(value: $answer['minimum_age'] ?? null),
            sections: is_array($answer['sections'] ?? null) ? AnswerValues::strings(value: $answer['sections']) : null,
            presentation: isset($answer['presentation'])
                ? AnswerValues::intCase(enum: LegalPresentation::class, value: $answer['presentation'])
                : null,
            mustAccept: AnswerValues::flag(value: $answer['must_accept'] ?? null),
            changeNote: AnswerValues::text(value: $answer['change_note'] ?? null),
            acceptsNotLegalAdvice: AnswerValues::flag(value: $answer['accepts_not_legal_advice'] ?? null),
        );
    }
}
