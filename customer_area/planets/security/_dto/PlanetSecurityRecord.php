<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\security\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\SolarSystemSecurity;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthPlanetSecurity::get()` answers (`PlanetSecurityPage` in the API document). */
final readonly class PlanetSecurityRecord
{
    /** @internal */
    public function __construct(
        /** The galaxy's name, used in the breadcrumb trail. */
        public string $galaxyDisplayName,
        /** The solar system's name, used in the breadcrumb trail. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy this page belongs to. */
        public int $galaxyId,
        /** The ID of the solar system this page belongs to. */
        public int $solarSystemId,
        /** The planet's ID, which is also its client_id. */
        public int $planetId,
        /** The planet's name, which users see when they sign in. */
        public string $planetDisplayName,
        /**
         * The planet's own security settings. Each field is null when inheriting from the solar system.
         * Durations are in minutes.
         */
        public PlanetSecurity $security,
        /**
         * Security settings of the parent solar system, which the planet inherits or can only make stricter.
         * Durations are in minutes, and null means no limit.
         */
        public SolarSystemSecurity $solarSystemSecurity,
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
            planetId: AnswerValues::requiredId(value: $answer['planet_id'] ?? null),
            planetDisplayName: AnswerValues::requiredText(value: $answer['planet_display_name'] ?? null),
            security: PlanetSecurity::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['security'] ?? null,
            )),
            solarSystemSecurity: SolarSystemSecurity::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['solar_system_security'] ?? null,
            )),
        );
    }
}
