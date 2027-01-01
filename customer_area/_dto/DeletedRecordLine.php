<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `GalaxyRecord::$deletedSolarSystems` (`DeletedRecordLine` in the API document). */
final readonly class DeletedRecordLine
{
    /** @internal */
    public function __construct(
        /** The ID of the deleted record. */
        public int $recordId,
        /** When the record was deleted, in Unix seconds. */
        public int $deletedAt,
        /**
         * When the record will be permanently deleted, in Unix seconds (30 days after deletion). Until then,
         * it can still be restored.
         */
        public int $restorableUntil,
        /** Display summary of when the record was deleted and how long it can still be restored. */
        public string $state,
        /** What is asked before it is restored: its kind, its name and what comes back with it. */
        public string $restoreQuestion,
        /** Path to send a POST request to restore the record. */
        public string $restoreUrl,
        /**
         * The record's name: the display name of a galaxy, solar system or planet, the name of a role, or a
         * user's username.
         */
        public ?string $name = null,
        /** The page that asks before the record is deleted permanently, for those who may. */
        public ?string $permanentDeletionUrl = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            recordId: AnswerValues::requiredId(value: $answer['record_id'] ?? null),
            deletedAt: AnswerValues::requiredNumber(value: $answer['deleted_at'] ?? null),
            restorableUntil: AnswerValues::requiredNumber(value: $answer['restorable_until'] ?? null),
            state: AnswerValues::requiredText(value: $answer['state'] ?? null),
            restoreQuestion: AnswerValues::requiredText(value: $answer['restore_question'] ?? null),
            restoreUrl: AnswerValues::requiredText(value: $answer['restore_url'] ?? null),
            name: AnswerValues::text(value: $answer['name'] ?? null),
            permanentDeletionUrl: AnswerValues::text(value: $answer['permanent_deletion_url'] ?? null),
        );
    }
}
