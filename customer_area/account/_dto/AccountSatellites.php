<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthAccount::deleteSatellite()` answers (`AccountSatellites` in the API document). */
final readonly class AccountSatellites
{
    /**
     * @internal
     *
     * @param list<AccountSatellite> $satellites
     */
    public function __construct(
        /** The apps the user has authorized (satellites), after the change, newest first. */
        public array $satellites,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            satellites: array_map(
                AccountSatellite::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['satellites'] ?? null)),
            ),
        );
    }
}
