<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** `ExternalProviderRecord::$directory` (`ExternalProviderDirectory` in the API document). */
final readonly class ExternalProviderDirectory
{
    /** @internal */
    public function __construct(
        /** The directory (tenant) ID. */
        public string $tenantId,
        /** The day an administrator last gave admin consent for ZanAuth in the directory. */
        public int $approvedAt,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            tenantId: AnswerValues::requiredText(value: $answer['tenant_id'] ?? null),
            approvedAt: AnswerValues::requiredNumber(value: $answer['approved_at'] ?? null),
        );
    }
}
