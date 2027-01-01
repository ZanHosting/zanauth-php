<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\targets\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\DeletedRecordLine;
use ZanHosting\ZanAuth\customer_area\_dto\TargetTypeLine;
use ZanHosting\ZanAuth\customer_area\_dto\TargetTypeSummary;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthTargets::getOverview()` answers (`TargetsPage` in the API document). */
final readonly class TargetsOverview
{
    /**
     * @internal
     *
     * @param list<TargetTypeSummary> $topLevelTargetTypes
     * @param list<TargetTypeLine> $targetTypes
     * @param list<DeletedRecordLine> $deletedTargetTypes
     */
    public function __construct(
        /** The name of the galaxy the solar system belongs to, as shown in the customer area. */
        public string $galaxyDisplayName,
        /** The solar system's name, as shown on its sign-in pages and in the emails it sends. */
        public string $solarSystemDisplayName,
        /** The ID of the galaxy the solar system belongs to. */
        public int $galaxyId,
        /** The ID of the solar system the targets belong to. */
        public int $solarSystemId,
        /** Top-level target types */
        public array $topLevelTargetTypes,
        /** Every target type of the solar system, oldest first. */
        public array $targetTypes,
        /** Whether your roles allow you to rename and delete the solar system's targets (beings:write). */
        public bool $mayWrite,
        /** Target types deleted within the last 30 days, newest first, for those who may restore them. */
        public array $deletedTargetTypes,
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
            topLevelTargetTypes: array_map(
                TargetTypeSummary::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(
                    value: $answer['top_level_target_types'] ?? null,
                )),
            ),
            targetTypes: array_map(
                TargetTypeLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['target_types'] ?? null)),
            ),
            mayWrite: AnswerValues::requiredFlag(value: $answer['may_write'] ?? null),
            deletedTargetTypes: array_map(
                DeletedRecordLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['deleted_target_types'] ?? null)),
            ),
        );
    }
}
