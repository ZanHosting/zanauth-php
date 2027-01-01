<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\legal\versions\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `LegalDocumentVersionSearchAnswer::$rows` (`LegalDocumentVersionLine` in the API document). */
final readonly class LegalDocumentVersionLine
{
    /** @internal */
    public function __construct(
        /** The version's ID. */
        public int $versionId,
        /** The version number, starting from 1. */
        public int $versionNumber,
        /** When it was published, in Unix seconds. */
        public int $publishedAt,
        /** Whether existing users were required to accept this version at their next sign-in. */
        public bool $mustAccept,
        /** Permanent public URL for this specific version. */
        public string $publicUrl,
        /** Summary of what changed in this version, written by the publisher. */
        public ?string $changeNote = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            versionId: AnswerValues::requiredId(value: $answer['version_id'] ?? null),
            versionNumber: AnswerValues::requiredNumber(value: $answer['version_number'] ?? null),
            publishedAt: AnswerValues::requiredNumber(value: $answer['published_at'] ?? null),
            mustAccept: AnswerValues::requiredFlag(value: $answer['must_accept'] ?? null),
            publicUrl: AnswerValues::requiredText(value: $answer['public_url'] ?? null),
            changeNote: AnswerValues::text(value: $answer['change_note'] ?? null),
        );
    }
}
