<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `Graph::$lines` (`GraphLine` in the API document). */
final readonly class GraphLine
{
    /** @internal */
    public function __construct(
        /** The line's name as shown in the legend and the table of numbers. */
        public string $name,
        /**
         * The line as SVG path data, in a box 1000 units wide and 1000 units high. It covers the slices that
         * have ended, in runs of two or more values without a gap.
         */
        public string $path,
        /**
         * The area under the line for slices that have ended, as SVG path data in the same box. It is only set
         * when the graph has a single line.
         */
        public string $areaPath,
        /**
         * Values with no neighboring value to connect to, as SVG path data in the same box. Each is a
         * zero-length line drawn as a large dot.
         */
        public string $lonePointsPath,
        /**
         * The line's own color as a hex code, such as a site's primary color. When it is null, the line uses
         * the Theme's color for its position.
         */
        public ?string $ownColor,
        /** The line's own color in dark mode as a hex code, when it differs from the light-mode color. */
        public ?string $ownColorDark,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            name: AnswerValues::requiredText(value: $answer['name'] ?? null),
            path: AnswerValues::requiredText(value: $answer['path'] ?? null),
            areaPath: AnswerValues::requiredText(value: $answer['area_path'] ?? null),
            lonePointsPath: AnswerValues::requiredText(value: $answer['lone_points_path'] ?? null),
            ownColor: AnswerValues::text(value: $answer['own_color'] ?? null),
            ownColorDark: AnswerValues::text(value: $answer['own_color_dark'] ?? null),
        );
    }
}
