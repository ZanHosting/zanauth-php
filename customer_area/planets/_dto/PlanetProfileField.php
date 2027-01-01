<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\ProfileFieldType;
use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `PlanetSettingsPage::$profileFields` (`PlanetProfileField` in the API document). */
final readonly class PlanetProfileField
{
    /** @internal */
    public function __construct(
        /**
         * Which profile field this is: first name, last name, middle name, display name, nickname, email,
         * phone number, address, time zone, language, picture URL, website URL, profile URL, gender,
         * birthdate.
         */
        public ProfileFieldType|int $type,
        /**
         * How the solar system asks for this field: disabled when it is not asked, enabled when optional, or
         * required.
         */
        public RecordStatus|int $solarSystemStatus,
        /**
         * How the planet itself asks for this field: disabled when it is not asked, enabled when optional, or
         * required, or null when it follows the solar system.
         */
        public RecordStatus|int|null $ownStatus = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            type: AnswerValues::intCase(enum: ProfileFieldType::class, value: $answer['type'] ?? null),
            solarSystemStatus: AnswerValues::intCase(
                enum: RecordStatus::class,
                value: $answer['solar_system_status'] ?? null,
            ),
            ownStatus: isset($answer['own_status'])
                ? AnswerValues::intCase(enum: RecordStatus::class, value: $answer['own_status'])
                : null,
        );
    }
}
