<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthAccount::endSignIn()` answers (`AccountSignIns` in the API document). */
final readonly class AccountSignIns
{
    /**
     * @internal
     *
     * @param list<AccountSignIn> $signIns
     */
    public function __construct(
        /** Remaining active sign-ins, ordered by most recently used first. */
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
                AccountSignIn::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['sign_ins'] ?? null)),
            ),
        );
    }
}
