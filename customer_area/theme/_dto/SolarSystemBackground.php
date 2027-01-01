<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\theme\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthThemeBackgroundDark::delete()` answers (`SolarSystemBackground` in the API document). */
final readonly class SolarSystemBackground
{
    /** @internal */
    public function __construct(
        /** URL where the light-mode background image is served, or null if none is set. */
        public ?string $backgroundLightUrl = null,
        /** URL where the dark-mode background image is served, or null if none is set. */
        public ?string $backgroundDarkUrl = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            backgroundLightUrl: AnswerValues::text(value: $answer['background_light_url'] ?? null),
            backgroundDarkUrl: AnswerValues::text(value: $answer['background_dark_url'] ?? null),
        );
    }
}
