<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function get_object_vars;

/** What `ZanAuthPlanets::createClientSecret()` answers (`ClientSecretAnswer` in the API document). */
final readonly class ClientSecretAnswer
{
    /** @internal */
    public function __construct(
        /** The newly generated client secret. Shown only once. */
        #[SensitiveParameter] public string $clientSecret,
        /** Always true, because the planet now has this secret. */
        public bool $hasClientSecret,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            clientSecret: AnswerValues::requiredText(value: $answer['client_secret'] ?? null),
            hasClientSecret: AnswerValues::requiredFlag(value: $answer['has_client_secret'] ?? null),
        );
    }

    /** Never the secrets it holds. */
    public function __debugInfo(): array
    {
        return ['clientSecret' => '(hidden)'] + get_object_vars($this);
    }
}
