<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthBeings::listLegalAcceptances()` answers (`BeingLegalAcceptances` in the API document). */
final readonly class BeingLegalAcceptances
{
    /**
     * @internal
     *
     * @param list<LegalAcceptanceLine> $acceptances
     */
    public function __construct(
        /** The galaxy's name. */
        public string $galaxyDisplayName,
        /** The solar system's name. */
        public string $solarSystemDisplayName,
        /** The galaxy's ID. */
        public int $galaxyId,
        /** The solar system's ID. */
        public int $solarSystemId,
        /** The being's ID. */
        public int $beingId,
        /** Legal document acceptance records, newest first (up to the latest 200). */
        public array $acceptances,
        /**
         * When the being last accepted its solar system's legal documents, in milliseconds since the Unix
         * epoch, or null if never accepted.
         */
        public ?int $legalAcceptedAt = null,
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
            beingId: AnswerValues::requiredId(value: $answer['being_id'] ?? null),
            acceptances: array_map(
                LegalAcceptanceLine::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['acceptances'] ?? null)),
            ),
            legalAcceptedAt: AnswerValues::number(value: $answer['legal_accepted_at'] ?? null),
        );
    }
}
