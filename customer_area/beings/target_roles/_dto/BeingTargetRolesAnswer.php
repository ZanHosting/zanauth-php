<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\target_roles\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthBeingTargetRoles::list()` answers (`BeingTargetRolesAnswer` in the API document). */
final readonly class BeingTargetRolesAnswer
{
    /**
     * @internal
     *
     * @param list<BeingTargetRolesLine> $targets
     */
    public function __construct(
        /**
         * One entry for each target where the being has at least one role. Targets where it has no role, and
         * URIs that match no target, are left out.
         */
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
                BeingTargetRolesLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['targets'] ?? null)),
            ),
        );
    }
}
