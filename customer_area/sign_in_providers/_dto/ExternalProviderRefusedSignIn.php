<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_enum\RefusedSignInCause;

/**
 * One of `ExternalProviderRefusedSignIns::$causes` (`ExternalProviderRefusedSignIn` in the API
 * document).
 */
final readonly class ExternalProviderRefusedSignIn
{
    /** @internal */
    public function __construct(
        /**
         * the provider was not reached, it refused the request, it refused the client ID or secret, it refused
         * the code, the answer does not fit the settings, the answer lacks something needed, ZanAuth's own
         * fault, an account from another directory.
         */
        public RefusedSignInCause|int $cause,
        /** When that last happened, in Unix seconds. */
        public int $refusedAt,
        /** What it means and what to do about it, in the caller's language. */
        public string $whatToDo,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            cause: AnswerValues::intCase(enum: RefusedSignInCause::class, value: $answer['cause'] ?? null),
            refusedAt: AnswerValues::requiredNumber(value: $answer['refused_at'] ?? null),
            whatToDo: AnswerValues::requiredText(value: $answer['what_to_do'] ?? null),
        );
    }
}
