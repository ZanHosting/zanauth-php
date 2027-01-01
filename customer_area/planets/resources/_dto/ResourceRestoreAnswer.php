<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\planets\resources\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\DeletedRecordLine;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthPlanetResources::restore()` answers (`ResourceRestoreAnswer` in the API document). */
final readonly class ResourceRestoreAnswer
{
    /**
     * @internal
     *
     * @param list<DeletedRecordLine> $deletedResources
     */
    public function __construct(
        /** The API resources still deleted, newest first. */
        public array $deletedResources,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            deletedResources: array_map(
                DeletedRecordLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['deleted_resources'] ?? null)),
            ),
        );
    }
}
