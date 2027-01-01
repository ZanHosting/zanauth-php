<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\payment_processors\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `PlatformAccountLine::$solarSystems` (`PlatformSolarSystemLine` in the API document). */
final readonly class PlatformSolarSystemLine
{
    /** @internal */
    public function __construct(
        /** The solar system's ID. */
        public int $solarSystemId,
        /** The solar system's display name. */
        public string $solarSystemDisplayName,
        /**
         * Whether the solar system offers the platform account at checkout. The solar system's Plans page
         * changes it.
         */
        public bool $offered,
        /** Whether the solar system offers the platform account at checkout, as shown on the page. */
        public string $offeredLabel,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            offered: AnswerValues::requiredFlag(value: $answer['offered'] ?? null),
            offeredLabel: AnswerValues::requiredText(value: $answer['offered_label'] ?? null),
        );
    }
}
