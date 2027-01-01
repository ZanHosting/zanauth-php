<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\LegalPresentation;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\beings\_enum\LegalAcceptedVia;

/** One of `BeingLegalAcceptances::$acceptances` (`LegalAcceptanceLine` in the API document). */
final readonly class LegalAcceptanceLine
{
    /** @internal */
    public function __construct(
        /** The acceptance record's ID in the tamper-evident log. */
        public int $acceptanceId,
        /** The ID of the accepted legal document. */
        public int $documentId,
        /** The ID of the accepted document version. */
        public int $versionId,
        /** When it was accepted, in Unix seconds. */
        public int $acceptedAt,
        /** How the document was presented to the user. */
        public LegalPresentation|int $presentation,
        /** The channel used to accept the document: browser, JSON API, or MCP. */
        public LegalAcceptedVia|int $acceptedVia,
        /** The permanent public URL of the accepted document version. */
        public string $publicUrl,
        /** The document's current title. */
        public ?string $title = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            acceptanceId: AnswerValues::requiredId(value: $answer['acceptance_id'] ?? null),
            documentId: AnswerValues::requiredId(value: $answer['document_id'] ?? null),
            versionId: AnswerValues::requiredId(value: $answer['version_id'] ?? null),
            acceptedAt: AnswerValues::requiredNumber(value: $answer['accepted_at'] ?? null),
            presentation: AnswerValues::intCase(enum: LegalPresentation::class, value: $answer['presentation'] ?? null),
            acceptedVia: AnswerValues::intCase(enum: LegalAcceptedVia::class, value: $answer['accepted_via'] ?? null),
            publicUrl: AnswerValues::requiredText(value: $answer['public_url'] ?? null),
            title: AnswerValues::text(value: $answer['title'] ?? null),
        );
    }
}
