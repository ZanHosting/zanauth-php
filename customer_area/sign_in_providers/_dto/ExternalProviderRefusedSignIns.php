<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** `ExternalProviderRecord::$refusedSignIns` (`ExternalProviderRefusedSignIns` in the API document). */
final readonly class ExternalProviderRefusedSignIns
{
    /**
     * @internal
     *
     * @param list<ExternalProviderRefusedSignIn> $causes
     */
    public function __construct(
        /** When a sign-in through this connection last worked, in Unix seconds; null when none has. */
        public ?int $lastWorkedAt,
        /** The reasons sign-ins were refused, each listed once, newest first. */
        public array $causes,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            lastWorkedAt: AnswerValues::number(value: $answer['last_worked_at'] ?? null),
            causes: array_map(
                ExternalProviderRefusedSignIn::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['causes'] ?? null)),
            ),
        );
    }
}
