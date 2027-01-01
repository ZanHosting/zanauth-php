<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\DeletedRecordLine;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthGalaxies::list()` answers (`GalaxiesPage` in the API document). */
final readonly class GalaxiesPage
{
    /**
     * @internal
     *
     * @param list<GalaxyCard> $galaxies
     * @param list<DeletedRecordLine> $deletedGalaxies
     */
    public function __construct(
        /**
         * The galaxies where you have a role on the galaxy itself or on one of its solar systems, sorted by
         * name.
         */
        public array $galaxies,
        /**
         * Galaxies you created or may delete that were deleted within the 30-day undo window, newest first (up
         * to 100), each with the URL to restore it.
         */
        public array $deletedGalaxies,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            galaxies: array_map(
                GalaxyCard::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['galaxies'] ?? null)),
            ),
            deletedGalaxies: array_map(
                DeletedRecordLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['deleted_galaxies'] ?? null)),
            ),
        );
    }
}
