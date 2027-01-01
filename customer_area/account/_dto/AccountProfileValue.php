<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\account\_enum\ProfileField;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `AccountProfile::$fields` (`AccountProfileValue` in the API document). */
final readonly class AccountProfileValue
{
    /** @internal */
    public function __construct(
        /**
         * The field's name, as the profile form names it: its OpenID Connect claim name, or one part of the
         * address.
         */
        public ProfileField|string $field,
        /** The field's current value, or null if it has none. */
        #[SensitiveParameter] public ?string $value,
        /**
         * Whether the field must be filled in. For the address, only its first part is marked, because any one
         * part is enough.
         */
        public bool $required,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(#[SensitiveParameter] array $answer): self
    {
        return new self(
            field: AnswerValues::stringCase(enum: ProfileField::class, value: $answer['field'] ?? null),
            value: AnswerValues::text(value: $answer['value'] ?? null),
            required: AnswerValues::requiredFlag(value: $answer['required'] ?? null),
        );
    }
}
