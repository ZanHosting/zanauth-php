<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\theme\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthTheme::get()` answers (`ThemePage` in the API document). */
final readonly class ThemeRecord
{
    /**
     * @internal
     *
     * @param list<SolarSystemFontLine> $fonts
     * @param list<FontChoice> $fontChoices
     */
    public function __construct(
        /** The name of the galaxy the solar system belongs to, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy the solar system belongs to. */
        public int $galaxyId,
        /** The ID of the solar system styled by this Theme. */
        public int $solarSystemId,
        /** Custom fonts added for this solar system's Theme, grouped by family. */
        public array $fonts,
        /**
         * Fonts available for this solar system's Theme, including built-in fonts, custom fonts, and any
         * currently selected fonts.
         */
        public array $fontChoices,
        /**
         * Theme and dark mode settings used to style the solar system's sign-in pages. Null values use the
         * defaults.
         */
        public SolarSystemThemeValues $theme,
        /** Whether your roles allow you to edit the Theme, logo, and icon (settings:write). */
        public bool $mayWrite,
        /** URL of the light-mode logo, or null if none is set. */
        public ?string $logoUrl = null,
        /** URL of the light-mode browser tab icon, or null if none is set. */
        public ?string $iconUrl = null,
        /** URL of the dark-mode logo, or null if none is set. */
        public ?string $logoDarkUrl = null,
        /** URL of the email logo, or null if none is set. */
        public ?string $emailLogoUrl = null,
        /** Why emails show the name instead of the logo, or null. */
        public ?string $emailLogoNotice = null,
        /** URL of the dark-mode browser tab icon, or null if none is set. */
        public ?string $iconDarkUrl = null,
        /** URL of the light-mode background, or null if none is set. */
        public ?string $backgroundLightUrl = null,
        /** URL of the dark-mode background, or null if none is set. */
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
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            fonts: array_map(
                SolarSystemFontLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['fonts'] ?? null)),
            ),
            fontChoices: array_map(
                FontChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['font_choices'] ?? null)),
            ),
            theme: SolarSystemThemeValues::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['theme'] ?? null,
            )),
            mayWrite: AnswerValues::requiredFlag(value: $answer['may_write'] ?? null),
            logoUrl: AnswerValues::text(value: $answer['logo_url'] ?? null),
            iconUrl: AnswerValues::text(value: $answer['icon_url'] ?? null),
            logoDarkUrl: AnswerValues::text(value: $answer['logo_dark_url'] ?? null),
            emailLogoUrl: AnswerValues::text(value: $answer['email_logo_url'] ?? null),
            emailLogoNotice: AnswerValues::text(value: $answer['email_logo_notice'] ?? null),
            iconDarkUrl: AnswerValues::text(value: $answer['icon_dark_url'] ?? null),
            backgroundLightUrl: AnswerValues::text(value: $answer['background_light_url'] ?? null),
            backgroundDarkUrl: AnswerValues::text(value: $answer['background_dark_url'] ?? null),
        );
    }
}
