<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/**
 * One of `ExternalProviderGroupSection::$profiles` (`ExternalProviderProfileOption` in the API
 * document).
 */
final readonly class ExternalProviderProfileOption
{
    /** @internal */
    public function __construct(
        /** The profile's ID. */
        public int $providerProfileId,
        /** The name of the provider, such as Google. */
        public string $name,
        /** Whether the profile is still a draft available for this solar system to try. */
        public bool $draft,
        /** The path of the page where you connect this provider. */
        public string $connectUrl,
        /** The URL where the provider's logo is served, or null if it has none. */
        public ?string $logoUrl = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            providerProfileId: AnswerValues::requiredId(value: $answer['provider_profile_id'] ?? null),
            name: AnswerValues::requiredText(value: $answer['name'] ?? null),
            draft: AnswerValues::requiredFlag(value: $answer['draft'] ?? null),
            connectUrl: AnswerValues::requiredText(value: $answer['connect_url'] ?? null),
            logoUrl: AnswerValues::text(value: $answer['logo_url'] ?? null),
        );
    }
}
