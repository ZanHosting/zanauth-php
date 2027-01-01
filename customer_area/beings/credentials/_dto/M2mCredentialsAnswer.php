<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\credentials\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function get_object_vars;

/** What `ZanAuthBeingCredentials::create()` answers (`M2mCredentialsAnswer` in the API document). */
final readonly class M2mCredentialsAnswer
{
    /** @internal */
    public function __construct(
        /** The client_id of the newly added credential. */
        public int $clientId,
        /** The newly created static key or client secret. Shown only once. */
        #[SensitiveParameter] public ?string $credential = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            clientId: AnswerValues::requiredId(value: $answer['client_id'] ?? null),
            credential: AnswerValues::text(value: $answer['credential'] ?? null),
        );
    }

    /** Never the secrets it holds. */
    public function __debugInfo(): array
    {
        return ['credential' => $this->credential === null ? null : '(hidden)'] + get_object_vars($this);
    }
}
