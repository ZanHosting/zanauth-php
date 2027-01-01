<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\sign_in_providers\_dto;

use ZanHosting\ZanAuth\customer_area\AnswerValues;
use ZanHosting\ZanAuth\customer_area\sign_in_providers\_enum\SignInProviderGroup;
use function array_map;

/** One of `ExternalProvidersOverview::$groups` (`ExternalProviderGroupSection` in the API document). */
final readonly class ExternalProviderGroupSection
{
    /**
     * @internal
     *
     * @param list<ExternalProviderProfileOption> $profiles
     */
    public function __construct(
        /** Which group it is: social connections, or enterprise connections. */
        public SignInProviderGroup|int $connectionGroup,
        /** The group's heading, such as Social connections. */
        public string $label,
        /** Short description shown under the group heading explaining what its connections are for. */
        public string $description,
        /** Provider profiles available to connect in this group. */
        public array $profiles,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            connectionGroup: AnswerValues::intCase(
                enum: SignInProviderGroup::class,
                value: $answer['connection_group'] ?? null,
            ),
            label: AnswerValues::requiredText(value: $answer['label'] ?? null),
            description: AnswerValues::requiredText(value: $answer['description'] ?? null),
            profiles: array_map(
                ExternalProviderProfileOption::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['profiles'] ?? null)),
            ),
        );
    }
}
