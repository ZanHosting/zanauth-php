<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/**
 * `ExternalProviderRecord::$domains` (`EmailDomainsSection` in the API document).
 * Email domains this enterprise connection is trusted to verify. Null for social connections, which
 * have no email domains.
 */
final readonly class EmailDomainsSection
{
    /** @internal */
    public function __construct(
        /** The connection's ID. */
        public int $connectionId,
        /** Whether your roles let you add, verify and remove this connection's email domains (settings:write). */
        public bool $mayWrite,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            connectionId: AnswerValues::requiredId(value: $answer['connection_id'] ?? null),
            mayWrite: AnswerValues::requiredFlag(value: $answer['may_write'] ?? null),
        );
    }
}
