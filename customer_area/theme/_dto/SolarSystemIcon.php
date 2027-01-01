<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\theme\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthThemeIcon::delete()` answers (`SolarSystemIcon` in the API document). */
final readonly class SolarSystemIcon
{
    /** @internal */
    public function __construct(
        /** URL where the light-mode browser-tab icon is served, or null if none is set. */
        public ?string $iconUrl = null,
        /** URL where the dark-mode browser-tab icon is served, or null if none is set. */
        public ?string $iconDarkUrl = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            iconUrl: AnswerValues::text(value: $answer['icon_url'] ?? null),
            iconDarkUrl: AnswerValues::text(value: $answer['icon_dark_url'] ?? null),
        );
    }
}
