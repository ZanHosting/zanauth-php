<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\DeletedRecordLine;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthPlanets::restore()` answers (`PlanetRestoreAnswer` in the API document). */
final readonly class PlanetRestoreAnswer
{
    /**
     * @internal
     *
     * @param list<DeletedRecordLine> $deletedPlanets
     */
    public function __construct(
        /**
         * Planets deleted within the undo window, newest first. Only populated if you have permission to
         * restore them.
         */
        public array $deletedPlanets,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            deletedPlanets: array_map(
                DeletedRecordLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['deleted_planets'] ?? null)),
            ),
        );
    }
}
