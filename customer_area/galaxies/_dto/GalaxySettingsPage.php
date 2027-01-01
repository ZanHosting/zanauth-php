<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthGalaxies::getSettings()` answers (`GalaxySettingsPage` in the API document). */
final readonly class GalaxySettingsPage
{
    /** @internal */
    public function __construct(
        /** The galaxy's ID. */
        public int $galaxyId,
        /** The galaxy's name, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** Whether your roles let you delete the galaxy (galaxy:delete). */
        public bool $mayDelete,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            mayDelete: AnswerValues::requiredFlag(value: $answer['may_delete'] ?? null),
        );
    }
}
