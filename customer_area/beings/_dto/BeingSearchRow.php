<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_enum\BeingKind;
use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `BeingSearchAnswer::$rows` (`BeingEntry` in the API document). */
final readonly class BeingSearchRow
{
    /** @internal */
    public function __construct(
        /** The user's ID. */
        public int $beingId,
        /** The user's username. */
        #[SensitiveParameter] public ?string $username,
        /** What kind of being this is: a person, a machine, an AI agent. */
        public BeingKind|int $kind,
        /** The kind of being, formatted for display: Person, Machine, or AI. */
        public string $kindLabel,
        /** The user's status, formatted for display: Enabled, Disabled, or Invited. */
        public RecordStatus|int $status,
        /** The user's status, formatted for display: Enabled, Disabled, or Invited. */
        public string $statusLabel,
        /** The path of the user's page. */
        public string $pageUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            beingId: AnswerValues::requiredId(value: $answer['being_id'] ?? null),
            username: AnswerValues::text(value: $answer['username'] ?? null),
            kind: AnswerValues::intCase(enum: BeingKind::class, value: $answer['kind'] ?? null),
            kindLabel: AnswerValues::requiredText(value: $answer['kind_label'] ?? null),
            status: AnswerValues::intCase(enum: RecordStatus::class, value: $answer['status'] ?? null),
            statusLabel: AnswerValues::requiredText(value: $answer['status_label'] ?? null),
            pageUrl: AnswerValues::requiredText(value: $answer['page_url'] ?? null),
        );
    }
}
