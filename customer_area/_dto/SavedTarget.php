<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthTargetTypes::createTarget()` answers (`TargetName` in the API document). */
final readonly class SavedTarget
{
    /** @internal */
    public function __construct(
        /** The target's ID. */
        public int $targetId,
        /** The target's URI, which appears in tokens. Renaming the target does not change it. */
        public string $uri,
        /** Updated display name for the target. */
        public string $displayName,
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
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
        );
    }
}
