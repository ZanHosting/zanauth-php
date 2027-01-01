<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\settings\_dto;

use ZanHosting\ZanAuth\customer_area\_enum\ProfileFieldType;
use ZanHosting\ZanAuth\customer_area\_enum\RecordStatus;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/** One of `SolarSystemSettingsRecord::$signUpFields` (`SignUpFieldLine` in the API document). */
final readonly class SignUpFieldLine
{
    /** @internal */
    public function __construct(
        /**
         * Which profile field this is: first name, last name, middle name, display name, nickname, email,
         * phone number, address, time zone, language, picture URL, website URL, profile URL, gender,
         * birthdate.
         */
        public ProfileFieldType|int $type,
        /**
         * Whether sign-up asks for this field: disabled when it is not asked, enabled when optional, or
         * required.
         */
        public RecordStatus|int $status,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            type: AnswerValues::intCase(enum: ProfileFieldType::class, value: $answer['type'] ?? null),
            status: AnswerValues::intCase(enum: RecordStatus::class, value: $answer['status'] ?? null),
        );
    }
}
