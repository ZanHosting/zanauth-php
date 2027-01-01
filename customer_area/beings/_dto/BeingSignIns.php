<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthBeings::endSignIn()` answers (`BeingSignIns` in the API document). */
final readonly class BeingSignIns
{
    /**
     * @internal
     *
     * @param list<BeingSignIn> $signIns
     */
    public function __construct(
        /** Remaining active sign-ins for this being, ordered by most recently used first. */
        public array $signIns,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            signIns: array_map(
                BeingSignIn::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['sign_ins'] ?? null)),
            ),
        );
    }
}
