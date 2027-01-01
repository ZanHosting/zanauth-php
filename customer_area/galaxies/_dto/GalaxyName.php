<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** What `ZanAuthGalaxies::update()` answers (`GalaxyName` in the API document). */
final readonly class GalaxyName
{
    /** @internal */
    public function __construct(
        /** The galaxy's ID. */
        public int $galaxyId,
        /** The galaxy's name after the change. */
        public string $galaxyDisplayName,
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
        );
    }
}
