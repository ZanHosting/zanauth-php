<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\theme\fonts\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\theme\_dto\SolarSystemFontLine;
use function array_map;

/** What `ZanAuthThemeFonts::create()` answers (`SolarSystemFonts` in the API document). */
final readonly class SolarSystemFonts
{
    /**
     * @internal
     *
     * @param list<SolarSystemFontLine> $fonts
     */
    public function __construct(
        /** Custom fonts added to the solar system for its theme, listed by family. */
        public array $fonts,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            fonts: array_map(
                SolarSystemFontLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['fonts'] ?? null)),
            ),
        );
    }
}
