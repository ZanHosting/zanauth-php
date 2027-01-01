<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\theme;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanAuth\customer_area\theme\_dto\ThemeRecord;
use ZanHosting\ZanAuth\customer_area\theme\_enum\ColorMode;
use ZanHosting\ZanAuth\customer_area\theme\_enum\IconStyle;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about one solar system's theme. For what an app usually needs, take
 * ZanAuthCustomerArea.
 */
final readonly class ZanAuthTheme extends SolarSystemCalls
{
    /** Show the solar system's sign-in page Theme settings, including its custom fonts. */
    public function get(): ThemeRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/theme');
        return $answer instanceof CustomerAreaRefusal ? $answer : ThemeRecord::fromAnswer(answer: $answer);
    }

    /**
     * Save the Theme and publish its stylesheet.
     *
     * @param string|null $primaryColor Main brand color for the solar system's sign-in pages, used for primary buttons and highlights, in #rrggbb format. Null uses the default (#00d1b2).
     * @param string|null $linkColor Color of links and link-styled buttons on the solar system's sign-in pages, in #rrggbb format. Null uses the default (#4258ff).
     * @param string|null $shadowColor Shadow color for cards, boxes, the navigation bar, menus, and dialogs on the sign-in pages, in #rrggbb format. Null uses the default (black).
     * @param int|null $shadowStrength Shadow opacity on the sign-in pages, in percent (0 disables shadows). Overlay menus and dialogs use shadows about three times stronger. Null uses the default (12).
     * @param string|null $primaryColorDark Main brand color for the sign-in pages in dark mode, in #rrggbb format. Null uses the light-mode color.
     * @param string|null $linkColorDark Color of links and link-styled buttons on the sign-in pages in dark mode, in #rrggbb format. Null uses the light-mode color.
     * @param string|null $shadowColorDark Shadow color on the sign-in pages in dark mode, in #rrggbb format. Null uses the light-mode color.
     * @param int|null $shadowStrengthDark Shadow opacity on the sign-in pages in dark mode, in percent (0 disables shadows). Null uses the light-mode value.
     * @param string|null $schemeColor Tint color for backgrounds, borders, grays, text, and shadows on the sign-in pages, in #rrggbb format (only hue and saturation are used). Null uses the default (#6e7991).
     * @param string|null $backgroundColor Background color for the solar system's sign-in pages in both light and dark mode, in #rrggbb format. Null uses the default color derived from the scheme.
     * @param float|null $radius Corner radius for tags, notices, messages, code blocks, and other small elements on the sign-in pages, in rem.
     * @param float|null $radiusButtons Corner radius for buttons on the sign-in pages, in rem. Near the upper end of the range, buttons become pill-shaped. Null uses the small elements radius.
     * @param float|null $radiusFields Corner radius for form fields (text inputs, dropdowns, and text areas) on the sign-in pages, in rem. Null uses the small elements radius.
     * @param float|null $radiusLarge Corner radius for cards, boxes, and the navigation bar on the sign-in pages, in rem.
     * @param int|null $controlBorderWidth Border width for buttons and form fields on the sign-in pages, in pixels.
     * @param float|null $navbarMargin How far the navigation bar on the sign-in pages stands from the top and sides of the window, in rem. At 0 the bar runs flush with the window's edges and its corners are square.
     * @param float|null $navbarPadding The room inside the navigation bar on the sign-in pages around its logo and links, in rem.
     * @param float|null $navbarHeight The navigation bar's height on the sign-in pages, in rem.
     * @param int|null $transparency Transparency of cards and boxes on the sign-in pages, in percent (0 is solid). Form fields and dialogs always stay solid.
     * @param int|null $blur Backdrop blur radius for cards and boxes on the sign-in pages, in pixels. Only visible when transparency is above 0.
     * @param int|null $dialogBackdropDimming This setting controls how much an open dialog on the sign-in pages darkens the page behind it, from 0 to 90 percent. At 0, the page is unchanged, and at 90, it is almost hidden. The page is darkened with the shadow color. You can see the effect on the “With a dialog open” tab in the preview.
     * @param int|null $dialogBackdropBlur This setting controls how much an open dialog on the sign-in pages blurs the page behind it, measured as a blur radius in pixels. At 0, the page stays sharp. You can see the effect on the “With a dialog open” tab in the preview.
     * @param int|null $navigationTransparency How see-through the navigation bar on the sign-in pages is, in percent: 0 is solid, and at 100 the page shows through completely. Its border and shadow fade with it. Its drop-down menus and the phone menu follow the same transparency, but they always stay at least 80 percent opaque so that their text stays readable. Once the page is scrolled, a bar more transparent than that blurs the page under it and shows its border, so that its links stay readable; at the top of the page it stays as set.
     * @param int|null $navigationBlur How much the sign-in page behind the navigation bar, its drop-down menus and the phone menu is blurred, in pixels. It only shows where they are see-through.
     * @param int|null $bodyFontId Body text font for the solar system's sign-in pages. Must be the ID of a built-in ZanAuth font or a custom font added to this solar system. Null uses the default (Inter).
     * @param int|null $headingFontId Heading font for the solar system's sign-in pages. Must be the ID of a built-in ZanAuth font or a custom font added to this solar system. Null uses the default (Inter).
     * @param int|null $codeFontId Monospace code font for the solar system's sign-in pages. Must be the ID of a built-in ZanAuth font or a custom font added to this solar system. Null uses the default system monospace font.
     * @param int|null $headingWeight Font weight for headings on the sign-in pages, from 100 to 900. Fonts with fewer weights fall back to the nearest available weight. Null uses the default (600).
     * @param ColorMode|null $colorMode Controls light or dark appearance on sign-in pages: auto follows the visitor's system preference, while light or dark locks the theme to one mode.
     * @param IconStyle|null $iconStyle Font Awesome style used for icons on the sign-in pages. If an icon is unavailable in the chosen style, it falls back to classic solid.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function set(
        ?string $primaryColor = null,
        ?string $linkColor = null,
        ?string $shadowColor = null,
        ?int $shadowStrength = null,
        ?string $primaryColorDark = null,
        ?string $linkColorDark = null,
        ?string $shadowColorDark = null,
        ?int $shadowStrengthDark = null,
        ?string $schemeColor = null,
        ?string $backgroundColor = null,
        ?float $radius = null,
        ?float $radiusButtons = null,
        ?float $radiusFields = null,
        ?float $radiusLarge = null,
        ?int $controlBorderWidth = null,
        ?float $navbarMargin = null,
        ?float $navbarPadding = null,
        ?float $navbarHeight = null,
        ?int $transparency = null,
        ?int $blur = null,
        ?int $dialogBackdropDimming = null,
        ?int $dialogBackdropBlur = null,
        ?int $navigationTransparency = null,
        ?int $navigationBlur = null,
        ?int $bodyFontId = null,
        ?int $headingFontId = null,
        ?int $codeFontId = null,
        ?int $headingWeight = null,
        ?ColorMode $colorMode = null,
        ?IconStyle $iconStyle = null,
        ?string $idempotencyKey = null,
    ): ?CustomerAreaRefusal {
        $body = [];
        if ($primaryColor !== null) {
            $body['primary_color'] = $primaryColor;
        }
        if ($linkColor !== null) {
            $body['link_color'] = $linkColor;
        }
        if ($shadowColor !== null) {
            $body['shadow_color'] = $shadowColor;
        }
        if ($shadowStrength !== null) {
            $body['shadow_strength'] = $shadowStrength;
        }
        if ($primaryColorDark !== null) {
            $body['primary_color_dark'] = $primaryColorDark;
        }
        if ($linkColorDark !== null) {
            $body['link_color_dark'] = $linkColorDark;
        }
        if ($shadowColorDark !== null) {
            $body['shadow_color_dark'] = $shadowColorDark;
        }
        if ($shadowStrengthDark !== null) {
            $body['shadow_strength_dark'] = $shadowStrengthDark;
        }
        if ($schemeColor !== null) {
            $body['scheme_color'] = $schemeColor;
        }
        if ($backgroundColor !== null) {
            $body['background_color'] = $backgroundColor;
        }
        if ($radius !== null) {
            $body['radius'] = $radius;
        }
        if ($radiusButtons !== null) {
            $body['radius_buttons'] = $radiusButtons;
        }
        if ($radiusFields !== null) {
            $body['radius_fields'] = $radiusFields;
        }
        if ($radiusLarge !== null) {
            $body['radius_large'] = $radiusLarge;
        }
        if ($controlBorderWidth !== null) {
            $body['control_border_width'] = $controlBorderWidth;
        }
        if ($navbarMargin !== null) {
            $body['navbar_margin'] = $navbarMargin;
        }
        if ($navbarPadding !== null) {
            $body['navbar_padding'] = $navbarPadding;
        }
        if ($navbarHeight !== null) {
            $body['navbar_height'] = $navbarHeight;
        }
        if ($transparency !== null) {
            $body['transparency'] = $transparency;
        }
        if ($blur !== null) {
            $body['blur'] = $blur;
        }
        if ($dialogBackdropDimming !== null) {
            $body['dialog_backdrop_dimming'] = $dialogBackdropDimming;
        }
        if ($dialogBackdropBlur !== null) {
            $body['dialog_backdrop_blur'] = $dialogBackdropBlur;
        }
        if ($navigationTransparency !== null) {
            $body['navigation_transparency'] = $navigationTransparency;
        }
        if ($navigationBlur !== null) {
            $body['navigation_blur'] = $navigationBlur;
        }
        if ($bodyFontId !== null) {
            $body['body_font_id'] = (string)$bodyFontId;
        }
        if ($headingFontId !== null) {
            $body['heading_font_id'] = (string)$headingFontId;
        }
        if ($codeFontId !== null) {
            $body['code_font_id'] = (string)$codeFontId;
        }
        if ($headingWeight !== null) {
            $body['heading_weight'] = $headingWeight;
        }
        if ($colorMode !== null) {
            $body['color_mode'] = $colorMode->value;
        }
        if ($iconStyle !== null) {
            $body['icon_style'] = $iconStyle->value;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: '/theme',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }
}
