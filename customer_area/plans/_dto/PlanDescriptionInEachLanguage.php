<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\plans\_dto;

use BackedEnum;
use ZanHosting\ZanAuth\customer_area\_enum\Language;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\plans\_dto\PlanDescriptionInOneLanguage;
use function array_filter;
use function array_map;

/**
 * `$descriptionInEachLanguage` of `ZanAuthPlans::create()` (`PlanDescriptionInEachLanguage` in the API
 * document).
 */
final readonly class PlanDescriptionInEachLanguage
{
    /** @param list<PlanDescriptionInOneLanguage> $values */
    public function __construct(
        /** One entry for each language that has words, with the original language first. */
        public array $values,
        /** The language the words were first written in, or null if none has been set. */
        public Language|int|null $originalLanguage = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            values: array_map(
                PlanDescriptionInOneLanguage::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['values'] ?? null)),
            ),
            originalLanguage: isset($answer['original_language'])
                ? AnswerValues::intCase(enum: Language::class, value: $answer['original_language'])
                : null,
        );
    }

    /**
     * @internal
     *
     * @return array<string, mixed>
     */
    public function toRequest(): array
    {
        return array_filter(
            [
                'values' => array_map(static fn(PlanDescriptionInOneLanguage $entry): array => array_filter(
                    [
                        'language' => $entry->language === null
                            ? null
                            : ($entry->language instanceof BackedEnum ? $entry->language->value : $entry->language),
                        'value' => $entry->value,
                        'original_is_newer' => $entry->originalIsNewer,
                        'still_matches_original' => $entry->stillMatchesOriginal,
                    ],
                    static fn(mixed $value): bool => $value !== null,
                ), $this->values),
                'original_language' => $this->originalLanguage === null
                    ? null
                    : (
                        $this->originalLanguage instanceof BackedEnum
                            ? $this->originalLanguage->value
                            : $this->originalLanguage
                    ),
            ],
            static fn(mixed $value): bool => $value !== null,
        );
    }
}
