<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_enum\ProviderFieldKind;

/** One of `ExternalProviderRecord::$fields` (`ExternalProviderFieldLine` in the API document). */
final readonly class ExternalProviderFieldLine
{
    /** @internal */
    public function __construct(
        /**
         * Which field it is: client ID, client secret, issuer, tenant ID, team ID, key ID, private key, or
         * metadata URL.
         */
        public ProviderFieldKind|int $field,
        /** The name the API takes the value under. */
        public string $name,
        /** What this provider calls the field, such as Application (client) ID. */
        public string $label,
        /**
         * Guidance for filling in the field (such as where to find the value at the provider), or null if the
         * profile has none.
         */
        public ?string $guidance = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            field: AnswerValues::intCase(enum: ProviderFieldKind::class, value: $answer['field'] ?? null),
            name: AnswerValues::requiredText(value: $answer['name'] ?? null),
            label: AnswerValues::requiredText(value: $answer['label'] ?? null),
            guidance: AnswerValues::text(value: $answer['guidance'] ?? null),
        );
    }
}
