<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\legal\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** What `ZanAuthLegal::getOverview()` answers (`LegalPage` in the API document). */
final readonly class LegalOverview
{
    /**
     * @internal
     *
     * @param list<LegalTemplateForm> $templates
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
        /** Whether the caller can edit the solar system's legal documents (settings:write). */
        public bool $mayWrite,
        /** ZanAuth legal templates that this solar system has not enabled yet. */
        public array $templates,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            galaxyDisplayName: AnswerValues::requiredText(value: $answer['galaxy_display_name'] ?? null),
            solarSystemDisplayName: AnswerValues::requiredText(value: $answer['solar_system_display_name'] ?? null),
            galaxyId: AnswerValues::requiredId(value: $answer['galaxy_id'] ?? null),
            solarSystemId: AnswerValues::requiredId(value: $answer['solar_system_id'] ?? null),
            mayWrite: AnswerValues::requiredFlag(value: $answer['may_write'] ?? null),
            templates: array_map(
                LegalTemplateForm::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['templates'] ?? null)),
            ),
        );
    }
}
