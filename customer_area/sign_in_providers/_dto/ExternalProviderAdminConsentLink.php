<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/**
 * `ExternalProviderRecord::$adminConsentLink` (`ExternalProviderAdminConsentLink` in the API
 * document).
 */
final readonly class ExternalProviderAdminConsentLink
{
    /** @internal */
    public function __construct(
        /** Whether a link can be made: the connection still waits for admin consent. */
        public bool $canMake,
        /** What the newest link is now: live, used, replaced, expired or no longer working. */
        public ?string $state = null,
        /** The day the newest link runs or ran out. */
        public ?int $expiresAt = null,
        /** The day admin consent came through it. */
        public ?int $usedAt = null,
        /** The Microsoft directory that approved. */
        public ?string $approvedTenantId = null,
        /**
         * The username of the administrator who approved. Empty while nobody has used the link, and also when
         * the name can't be shown right now; used_on tells which.
         */
        #[SensitiveParameter] public ?string $usedUsername = null,
        /** Whether a guest of the directory approved, which never turns the sign-in on. */
        public ?bool $usedByGuest = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            canMake: AnswerValues::requiredFlag(value: $answer['can_make'] ?? null),
            state: AnswerValues::text(value: $answer['state'] ?? null),
            expiresAt: AnswerValues::number(value: $answer['expires_at'] ?? null),
            usedAt: AnswerValues::number(value: $answer['used_at'] ?? null),
            approvedTenantId: AnswerValues::text(value: $answer['approved_tenant_id'] ?? null),
            usedUsername: AnswerValues::text(value: $answer['used_username'] ?? null),
            usedByGuest: AnswerValues::flag(value: $answer['used_by_guest'] ?? null),
        );
    }
}
