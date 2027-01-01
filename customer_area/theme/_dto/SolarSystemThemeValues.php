<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\theme\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\theme\_enum\ColorMode;
use ZanHosting\ZanAuth\customer_area\theme\_enum\IconStyle;

/**
 * `ThemeRecord::$theme` (`SolarSystemThemeValues` in the API document).
 * The theme and dark mode settings used to render the solar system's sign-in pages. Any null value
 * uses the default.
 */
final readonly class SolarSystemThemeValues
{
    /** @internal */
    public function __construct(
        /**
         * Main brand color for the solar system's sign-in pages, used for primary buttons and highlights, in
         * #rrggbb format. Null uses the default (#00d1b2).
         */
        public ?string $primaryColor = null,
        /**
         * Color of links and link-styled buttons on the solar system's sign-in pages, in #rrggbb format. Null
         * uses the default (#4258ff).
         */
        public ?string $linkColor = null,
        /**
         * Shadow color for cards, boxes, the navigation bar, menus, and dialogs on the sign-in pages, in
         * #rrggbb format. Null uses the default (black).
         */
        public ?string $shadowColor = null,
        /**
         * Shadow opacity on the sign-in pages, in percent (0 disables shadows). Overlay menus and dialogs use
         * shadows about three times stronger. Null uses the default (12).
         */
        public ?int $shadowStrength = null,
        /**
         * Main brand color for the sign-in pages in dark mode, in #rrggbb format. Null uses the light-mode
         * color.
         */
        public ?string $primaryColorDark = null,
        /**
         * Color of links and link-styled buttons on the sign-in pages in dark mode, in #rrggbb format. Null
         * uses the light-mode color.
         */
        public ?string $linkColorDark = null,
        /** Shadow color on the sign-in pages in dark mode, in #rrggbb format. Null uses the light-mode color. */
        public ?string $shadowColorDark = null,
        /**
         * Shadow opacity on the sign-in pages in dark mode, in percent (0 disables shadows). Null uses the
         * light-mode value.
         */
        public ?int $shadowStrengthDark = null,
        /**
         * Tint color for backgrounds, borders, grays, text, and shadows on the sign-in pages, in #rrggbb
         * format (only hue and saturation are used). Null uses the default (#6e7991).
         */
        public ?string $schemeColor = null,
        /**
         * Background color for the solar system's sign-in pages in both light and dark mode, in #rrggbb
         * format. Null uses the default color derived from the scheme.
         */
        public ?string $backgroundColor = null,
        /**
         * Corner radius for tags, notices, messages, code blocks, and other small elements on the sign-in
         * pages, in rem.
         */
        public ?float $radius = null,
        /**
         * Corner radius for buttons on the sign-in pages, in rem. Near the upper end of the range, buttons
         * become pill-shaped. Null uses the small elements radius.
         */
        public ?float $radiusButtons = null,
        /**
         * Corner radius for form fields (text inputs, dropdowns, and text areas) on the sign-in pages, in rem.
         * Null uses the small elements radius.
         */
        public ?float $radiusFields = null,
        /** Corner radius for cards, boxes, and the navigation bar on the sign-in pages, in rem. */
        public ?float $radiusLarge = null,
        /** Border width for buttons and form fields on the sign-in pages, in pixels. */
        public ?int $controlBorderWidth = null,
        /**
         * How far the navigation bar on the sign-in pages stands from the top and sides of the window, in rem.
         * At 0 the bar runs flush with the window's edges and its corners are square.
         */
        public ?float $navbarMargin = null,
        /** The room inside the navigation bar on the sign-in pages around its logo and links, in rem. */
        public ?float $navbarPadding = null,
        /** The navigation bar's height on the sign-in pages, in rem. */
        public ?float $navbarHeight = null,
        /**
         * Transparency of cards and boxes on the sign-in pages, in percent (0 is solid). Form fields and
         * dialogs always stay solid.
         */
        public ?int $transparency = null,
        /**
         * Backdrop blur radius for cards and boxes on the sign-in pages, in pixels. Only visible when
         * transparency is above 0.
         */
        public ?int $blur = null,
        /**
         * This setting controls how much an open dialog on the sign-in pages darkens the page behind it, from
         * 0 to 90 percent. At 0, the page is unchanged, and at 90, it is almost hidden. The page is darkened
         * with the shadow color. You can see the effect on the “With a dialog open” tab in the preview.
         */
        public ?int $dialogBackdropDimming = null,
        /**
         * This setting controls how much an open dialog on the sign-in pages blurs the page behind it,
         * measured as a blur radius in pixels. At 0, the page stays sharp. You can see the effect on the “With
         * a dialog open” tab in the preview.
         */
        public ?int $dialogBackdropBlur = null,
        /**
         * How see-through the navigation bar on the sign-in pages is, in percent: 0 is solid, and at 100 the
         * page shows through completely. Its border and shadow fade with it. Its drop-down menus and the phone
         * menu follow the same transparency, but they always stay at least 80 percent opaque so that their
         * text stays readable. Once the page is scrolled, a bar more transparent than that blurs the page
         * under it and shows its border, so that its links stay readable; at the top of the page it stays as
         * set.
         */
        public ?int $navigationTransparency = null,
        /**
         * How much the sign-in page behind the navigation bar, its drop-down menus and the phone menu is
         * blurred, in pixels. It only shows where they are see-through.
         */
        public ?int $navigationBlur = null,
        /**
         * Body text font for the solar system's sign-in pages. Must be the ID of a built-in ZanAuth font or a
         * custom font added to this solar system. Null uses the default (Inter).
         */
        public ?int $bodyFontId = null,
        /**
         * Heading font for the solar system's sign-in pages. Must be the ID of a built-in ZanAuth font or a
         * custom font added to this solar system. Null uses the default (Inter).
         */
        public ?int $headingFontId = null,
        /**
         * Monospace code font for the solar system's sign-in pages. Must be the ID of a built-in ZanAuth font
         * or a custom font added to this solar system. Null uses the default system monospace font.
         */
        public ?int $codeFontId = null,
        /**
         * Font weight for headings on the sign-in pages, from 100 to 900. Fonts with fewer weights fall back
         * to the nearest available weight. Null uses the default (600).
         */
        public ?int $headingWeight = null,
        /**
         * Controls light or dark appearance on sign-in pages: auto follows the visitor's system preference,
         * while light or dark locks the theme to one mode.
         */
        public ColorMode|int|null $colorMode = null,
        /**
         * Font Awesome style used for icons on the sign-in pages. If an icon is unavailable in the chosen
         * style, it falls back to classic solid.
         */
        public IconStyle|int|null $iconStyle = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            primaryColor: AnswerValues::text(value: $answer['primary_color'] ?? null),
            linkColor: AnswerValues::text(value: $answer['link_color'] ?? null),
            shadowColor: AnswerValues::text(value: $answer['shadow_color'] ?? null),
            shadowStrength: AnswerValues::number(value: $answer['shadow_strength'] ?? null),
            primaryColorDark: AnswerValues::text(value: $answer['primary_color_dark'] ?? null),
            linkColorDark: AnswerValues::text(value: $answer['link_color_dark'] ?? null),
            shadowColorDark: AnswerValues::text(value: $answer['shadow_color_dark'] ?? null),
            shadowStrengthDark: AnswerValues::number(value: $answer['shadow_strength_dark'] ?? null),
            schemeColor: AnswerValues::text(value: $answer['scheme_color'] ?? null),
            backgroundColor: AnswerValues::text(value: $answer['background_color'] ?? null),
            radius: AnswerValues::decimal(value: $answer['radius'] ?? null),
            radiusButtons: AnswerValues::decimal(value: $answer['radius_buttons'] ?? null),
            radiusFields: AnswerValues::decimal(value: $answer['radius_fields'] ?? null),
            radiusLarge: AnswerValues::decimal(value: $answer['radius_large'] ?? null),
            controlBorderWidth: AnswerValues::number(value: $answer['control_border_width'] ?? null),
            navbarMargin: AnswerValues::decimal(value: $answer['navbar_margin'] ?? null),
            navbarPadding: AnswerValues::decimal(value: $answer['navbar_padding'] ?? null),
            navbarHeight: AnswerValues::decimal(value: $answer['navbar_height'] ?? null),
            transparency: AnswerValues::number(value: $answer['transparency'] ?? null),
            blur: AnswerValues::number(value: $answer['blur'] ?? null),
            dialogBackdropDimming: AnswerValues::number(value: $answer['dialog_backdrop_dimming'] ?? null),
            dialogBackdropBlur: AnswerValues::number(value: $answer['dialog_backdrop_blur'] ?? null),
            navigationTransparency: AnswerValues::number(value: $answer['navigation_transparency'] ?? null),
            navigationBlur: AnswerValues::number(value: $answer['navigation_blur'] ?? null),
            bodyFontId: AnswerValues::id(value: $answer['body_font_id'] ?? null),
            headingFontId: AnswerValues::id(value: $answer['heading_font_id'] ?? null),
            codeFontId: AnswerValues::id(value: $answer['code_font_id'] ?? null),
            headingWeight: AnswerValues::number(value: $answer['heading_weight'] ?? null),
            colorMode: isset($answer['color_mode'])
                ? AnswerValues::intCase(enum: ColorMode::class, value: $answer['color_mode'])
                : null,
            iconStyle: isset($answer['icon_style'])
                ? AnswerValues::intCase(enum: IconStyle::class, value: $answer['icon_style'])
                : null,
        );
    }
}
