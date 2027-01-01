<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\theme\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthThemeEmailLogo::delete()` answers (`SolarSystemLogo` in the API document). */
final readonly class SolarSystemLogo
{
    /** @internal */
    public function __construct(
        /** URL where the light-mode logo is served, or null if none is set. */
        public ?string $logoUrl = null,
        /** URL where the dark-mode logo is served, or null if none is set. */
        public ?string $logoDarkUrl = null,
        /** URL where the email logo is served, or null if none is set. */
        public ?string $emailLogoUrl = null,
        /** Why emails show the name instead of the logo, or null. */
        public ?string $emailLogoNotice = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            logoUrl: AnswerValues::text(value: $answer['logo_url'] ?? null),
            logoDarkUrl: AnswerValues::text(value: $answer['logo_dark_url'] ?? null),
            emailLogoUrl: AnswerValues::text(value: $answer['email_logo_url'] ?? null),
            emailLogoNotice: AnswerValues::text(value: $answer['email_logo_notice'] ?? null),
        );
    }
}
