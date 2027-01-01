<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function get_object_vars;

/**
 * What `ZanAuthSignInProviders::createAdminConsentLink()` answers (`NewAdminConsentLinkAnswer` in the
 * API document).
 */
final readonly class NewAdminConsentLinkAnswer
{
    /** @internal */
    public function __construct(
        /** The address to send to the customer's IT administrator. It is shown only once. */
        #[SensitiveParameter] public string $adminConsentLinkUrl,
        /** When the link runs out, in Unix seconds. */
        public int $expiresAt,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            adminConsentLinkUrl: AnswerValues::requiredText(value: $answer['admin_consent_link_url'] ?? null),
            expiresAt: AnswerValues::requiredNumber(value: $answer['expires_at'] ?? null),
        );
    }

    /** Never the secrets it holds. */
    public function __debugInfo(): array
    {
        return ['adminConsentLinkUrl' => '(hidden)'] + get_object_vars($this);
    }
}
