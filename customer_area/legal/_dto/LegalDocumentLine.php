<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\legal\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\LegalPresentation;
use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\legal\_enum\LegalDocumentKind;
use ZanHosting\ZanAuth\customer_area\legal\_enum\LegalTemplate;

/** `LegalDocumentRecord::$document` (`LegalDocumentLine` in the API document). */
final readonly class LegalDocumentLine
{
    /** @internal */
    public function __construct(
        /** The legal document's ID. */
        public int $documentId,
        /** The document's display title. */
        public string $title,
        /**
         * The document type. Users agree to terms and other documents; a privacy policy only explains how data
         * is used, so sign-up links to it without requiring agreement.
         */
        public LegalDocumentKind|int $kind,
        /** The document type, in the language of the request. */
        public string $kindLabel,
        /** Whether the document is active at sign-up (enabled) or retired (disabled). */
        public RecordStatus|int $status,
        /** Whether the document has been retired, so sign-up no longer shows it. */
        public bool $retired,
        /**
         * How the document is presented at sign-up: line (named in a sentence by the sign-up button), checkbox
         * (users must check a box to agree), or notice (linked in the sign-up notice, always used for privacy
         * policies).
         */
        public LegalPresentation|int $presentation,
        /** How the document is presented at sign-up, in the language of the request. */
        public string $presentationLabel,
        /** The ID of the current version shown at sign-up. */
        public int $versionId,
        /** The current version's number, counting from 1. */
        public int $versionNumber,
        /** When the current version was published, in Unix seconds. */
        public int $publishedAt,
        /**
         * Number of users who have accepted countedFromVersionNumber or a newer version (users who are up to
         * date).
         */
        public int $acceptedCount,
        /**
         * The latest version that existing users were required to accept (or version 1 if none). Used as the
         * baseline for acceptedCount.
         */
        public int $countedFromVersionNumber,
        /**
         * A sentence in the language of the request that gives acceptedCount and countedFromVersionNumber,
         * such as how many people accepted version 2 or later.
         */
        public string $upToDateLabel,
        /**
         * Whether ZanAuth has published a newer version of this document's template that can be adopted from
         * the document's page.
         */
        public bool $templateUpdateAvailable,
        /** URL path to the document's page in the customer area. */
        public string $pageUrl,
        /** Public URL on the solar system's hostname displaying the current version. */
        public string $publicUrl,
        /** The ZanAuth template used to generate this document, or null for a custom document. */
        public LegalTemplate|int|null $template = null,
        /**
         * The version number of the ZanAuth template used to generate the current text, or null for a custom
         * document.
         */
        public ?int $templateVersionNumber = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            documentId: AnswerValues::requiredId(value: $answer['document_id'] ?? null),
            title: AnswerValues::requiredText(value: $answer['title'] ?? null),
            kind: AnswerValues::intCase(enum: LegalDocumentKind::class, value: $answer['kind'] ?? null),
            kindLabel: AnswerValues::requiredText(value: $answer['kind_label'] ?? null),
            status: AnswerValues::intCase(enum: RecordStatus::class, value: $answer['status'] ?? null),
            retired: AnswerValues::requiredFlag(value: $answer['retired'] ?? null),
            presentation: AnswerValues::intCase(enum: LegalPresentation::class, value: $answer['presentation'] ?? null),
            presentationLabel: AnswerValues::requiredText(value: $answer['presentation_label'] ?? null),
            versionId: AnswerValues::requiredId(value: $answer['version_id'] ?? null),
            versionNumber: AnswerValues::requiredNumber(value: $answer['version_number'] ?? null),
            publishedAt: AnswerValues::requiredNumber(value: $answer['published_at'] ?? null),
            acceptedCount: AnswerValues::requiredNumber(value: $answer['accepted_count'] ?? null),
            countedFromVersionNumber: AnswerValues::requiredNumber(
                value: $answer['counted_from_version_number'] ?? null,
            ),
            upToDateLabel: AnswerValues::requiredText(value: $answer['up_to_date_label'] ?? null),
            templateUpdateAvailable: AnswerValues::requiredFlag(value: $answer['template_update_available'] ?? null),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
            publicUrl: AnswerValues::requiredText(value: $answer['public_url'] ?? null),
            template: isset($answer['template'])
                ? AnswerValues::intCase(enum: LegalTemplate::class, value: $answer['template'])
                : null,
            templateVersionNumber: AnswerValues::number(value: $answer['template_version_number'] ?? null),
        );
    }
}
