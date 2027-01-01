<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\galaxies\solar_systems\_enum\Quota;

/** One of `SolarSystemRecord::$quotaUses` (`QuotaUseLine` in the API document). */
final readonly class QuotaUseLine
{
    /** @internal */
    public function __construct(
        /**
         * Which quota this is: users, planets, roles, targets, permissions, hostnames, sign-in providers,
         * resources, custom domains.
         */
        public Quota|int $quota,
        /** Current count in use. Deleted records do not count. */
        public int $count,
        /** Maximum allowed by the plan limit or an operator override. */
        public int $most,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            quota: AnswerValues::intCase(enum: Quota::class, value: $answer['quota'] ?? null),
            count: AnswerValues::requiredNumber(value: $answer['count'] ?? null),
            most: AnswerValues::requiredNumber(value: $answer['most'] ?? null),
        );
    }
}
