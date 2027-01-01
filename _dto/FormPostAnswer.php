<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\_dto;

use SensitiveParameter;

/**
 * What a form POST to ZanAuth came to: the JSON object it answered, or
 * why not, with the RFC 6749 error code when ZanAuth itself refused.
 *
 * @internal
 */
final readonly class FormPostAnswer
{
    /** @param array<string, mixed>|null $data */
    public function __construct(
        #[SensitiveParameter] public ?array $data,
        public ?string $error = null,
        public ?string $serverError = null,
    ) {}

    /** Never the answer, which may hold tokens. */
    public function __debugInfo(): array
    {
        return [
            'error' => $this->error,
            'serverError' => $this->serverError,
        ];
    }
}
