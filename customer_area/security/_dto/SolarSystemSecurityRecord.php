<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\security\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\SolarSystemSecurity;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthSecurity::get()` answers (`SolarSystemSecurityPage` in the API document). */
final readonly class SolarSystemSecurityRecord
{
    /** @internal */
    public function __construct(
        /** The name of the galaxy the solar system belongs to, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy the solar system belongs to. */
        public int $galaxyId,
        /** The solar system's ID. */
        public int $solarSystemId,
        /**
         * The solar system's security settings, which set the minimum for its planets (apps). A planet can
         * only make them stricter. Durations are in minutes, and null means no limit.
         */
        public SolarSystemSecurity $security,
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
            security: SolarSystemSecurity::fromAnswer(answer: AnswerValues::requiredArray(
                value: $answer['security'] ?? null,
            )),
        );
    }
}
