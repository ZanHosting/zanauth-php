<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\targets\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\beings\_dto\BeingTargetLine;
use function array_map;

/** What `ZanAuthBeingTargets::assignRoles()` answers (`BeingTargets` in the API document). */
final readonly class BeingTargets
{
    /**
     * @internal
     *
     * @param list<BeingTargetLine> $targets
     */
    public function __construct(
        /** Targets on which the user has roles, along with those roles, after the change. */
        public array $targets,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            targets: array_map(
                BeingTargetLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['targets'] ?? null)),
            ),
        );
    }
}
