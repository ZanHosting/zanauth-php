<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/**
 * What `ZanAuthGalaxies::checkSubdomain()` answers (`SubdomainAvailabilityAnswer` in the API
 * document).
 */
final readonly class SubdomainAvailabilityAnswer
{
    /** @internal */
    public function __construct(
        /** Whether the sign-in address is free to use. */
        public bool $available,
        /** A similar address that is free, when the one asked for is taken; otherwise null. */
        public ?string $suggestion = null,
        /**
         * Why neither may be saved, in words to show, when the name or address holds one of ZanHosting's own
         * names; else null.
         */
        public ?string $refused = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            available: AnswerValues::requiredFlag(value: $answer['available'] ?? null),
            suggestion: AnswerValues::text(value: $answer['suggestion'] ?? null),
            refused: AnswerValues::text(value: $answer['refused'] ?? null),
        );
    }
}
