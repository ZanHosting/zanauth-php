<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `GalaxiesPage::$galaxies` (`GalaxyCard` in the API document). */
final readonly class GalaxyCard
{
    /**
     * @internal
     *
     * @param list<string> $roles
     */
    public function __construct(
        /** The galaxy's ID. */
        public int $galaxyId,
        /** The galaxy's name, as shown in the customer area. */
        public string $displayName,
        /**
         * The names of the roles you have on the galaxy. Empty if you have access to the galaxy only through
         * one of its solar systems.
         */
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
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            displayName: AnswerValues::requiredText(value: $answer['display_name'] ?? null),
            roles: AnswerValues::strings(value: AnswerValues::requiredArray(value: $answer['roles'] ?? null)),
        );
    }
}
