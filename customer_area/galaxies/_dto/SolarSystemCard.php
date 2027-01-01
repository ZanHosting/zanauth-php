<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `GalaxyRecord::$solarSystems` (`SolarSystemCard` in the API document). */
final readonly class SolarSystemCard
{
    /**
     * @internal
     *
     * @param list<string> $roles
     */
    public function __construct(
        /** The solar system's ID. */
        public int $solarSystemId,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $displayName,
        /** Names of the roles you have on this solar system. */
        public array $roles,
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
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
            roles: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['roles'] ?? null)),
        );
    }
}
