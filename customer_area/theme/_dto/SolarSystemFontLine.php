<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\theme\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `ThemeRecord::$fonts` (`SolarSystemFontLine` in the API document). */
final readonly class SolarSystemFontLine
{
    /** @internal */
    public function __construct(
        /** The font's ID. */
        public int $fontId,
        /** The font family name as listed on Google Fonts, such as Chewy. */
        public string $family,
        /** Display label for the fetched font styles (or Default for the family's default style). */
        public string $stylesLabel,
        /** Formatted display size of the font's files. */
        public string $sizeLabel,
        /** Display name of the font's license. */
        public string $licenseLabel,
        /**
         * URL path for removing this custom font from the solar system via DELETE. Ends with ?_method=DELETE
         * so HTML forms can submit it via POST.
         */
        public string $removeUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            fontId: AnswerValues::requiredId(value: $answer['font_id'] ?? null),
            family: AnswerValues::requiredText(value: $answer['family'] ?? null),
            stylesLabel: AnswerValues::requiredText(value: $answer['styles_label'] ?? null),
            sizeLabel: AnswerValues::requiredText(value: $answer['size_label'] ?? null),
            licenseLabel: AnswerValues::requiredText(value: $answer['license_label'] ?? null),
            removeUrl: AnswerValues::requiredText(value: $answer['remove_url'] ?? null),
        );
    }
}
