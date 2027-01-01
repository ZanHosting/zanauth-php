<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\theme\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `ThemeRecord::$fontChoices` (`FontChoice` in the API document). */
final readonly class FontChoice
{
    /** @internal */
    public function __construct(
        /** The stored font's ID, which the form sends when this font is chosen. */
        public string $value,
        /** The font's name as the choice shows it, with its styles when two stored fonts share a family. */
        public string $label,
        /** The CSS font-family list the choice is drawn in: the font's family, then its fallback font. */
        public string $cssFontFamily,
        /** The address of the stylesheet that declares the font's faces, or null while the font has none. */
        public ?string $stylesheetUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            value: AnswerValues::requiredText(value: $answer['value'] ?? null),
            label: AnswerValues::requiredText(value: $answer['label'] ?? null),
            cssFontFamily: AnswerValues::requiredText(value: $answer['css_font_family'] ?? null),
            stylesheetUrl: AnswerValues::text(value: $answer['stylesheet_url'] ?? null),
        );
    }
}
