<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area;

use BackedEnum;
use UnexpectedValueException;
use function array_is_list;
use function ctype_digit;
use function is_array;
use function is_bool;
use function is_float;
use function is_int;
use function is_string;

/**
 * How the values of an answer of ZanAuth's customer area are read. A value
 * ZanAuth always answers that is missing throws: none is made up.
 *
 * @internal
 */
final class AnswerValues
{
    /** An id ZanAuth answered, a snowflake written as digits; null for anything else. */
    public static function id(mixed $value): ?int
    {
        if (is_int($value)) {
            return $value;
        }
        return is_string($value) && ctype_digit($value) ? (int)$value : null;
    }

    /** An id ZanAuth always answers where it answered one. */
    public static function requiredId(mixed $value): int
    {
        return (
            self::id(value: $value) ?? throw new UnexpectedValueException(
                message: 'ZanAuth answered without an id it always answers.',
            )
        );
    }

    /** A text ZanAuth answered; null where it answered none. */
    public static function text(mixed $value): ?string
    {
        return is_string($value) ? $value : null;
    }

    /** A text ZanAuth always answers. */
    public static function requiredText(mixed $value): string
    {
        return (
            self::text(value: $value) ?? throw new UnexpectedValueException(
                message: 'ZanAuth answered without a text it always answers.',
            )
        );
    }

    /** A number ZanAuth answered; null where it answered none. */
    public static function number(mixed $value): ?int
    {
        return is_int($value) ? $value : null;
    }

    /** A number ZanAuth always answers. */
    public static function requiredNumber(mixed $value): int
    {
        return (
            self::number(value: $value) ?? throw new UnexpectedValueException(
                message: 'ZanAuth answered without a number it always answers.',
            )
        );
    }

    /** A number with decimals ZanAuth answered; null where it answered none. */
    public static function decimal(mixed $value): ?float
    {
        return is_int($value) || is_float($value) ? (float)$value : null;
    }

    /** A number with decimals ZanAuth always answers. */
    public static function requiredDecimal(mixed $value): float
    {
        return (
            self::decimal(value: $value) ?? throw new UnexpectedValueException(
                message: 'ZanAuth answered without a number it always answers.',
            )
        );
    }

    /** A yes or no ZanAuth answered; null where it answered none. */
    public static function flag(mixed $value): ?bool
    {
        return is_bool($value) ? $value : null;
    }

    /** A yes or no ZanAuth always answers. */
    public static function requiredFlag(mixed $value): bool
    {
        return (
            self::flag(value: $value) ?? throw new UnexpectedValueException(
                message: 'ZanAuth answered without a yes or no it always answers.',
            )
        );
    }

    /**
     * An object or a list ZanAuth always answers.
     *
     * @return array<array-key, mixed>
     */
    public static function requiredArray(mixed $value): array
    {
        return is_array($value)
            ? $value
            : throw new UnexpectedValueException(
                message: 'ZanAuth answered without an object or a list it always answers.',
            );
    }

    /** @return list<mixed> A list ZanAuth always answers, as it came. */
    public static function requiredList(mixed $value): array
    {
        return is_array($value) && array_is_list($value)
            ? $value
            : throw new UnexpectedValueException(
                message: 'ZanAuth answered without a list it always answers.',
            );
    }

    /** @return list<int> The ids of a list ZanAuth answered. */
    public static function ids(mixed $value): array
    {
        $ids = [];
        foreach (is_array($value) ? $value : [] as $entry) {
            $id = self::id(value: $entry);
            if ($id !== null) {
                $ids[] = $id;
            }
        }
        return $ids;
    }

    /** @return list<array<string, mixed>> The objects of a list ZanAuth answered. */
    public static function list(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            return [];
        }
        $objects = [];
        foreach ($value as $entry) {
            if (is_array($entry)) {
                $objects[] = $entry;
            }
        }
        return $objects;
    }

    /** @return list<int> The numbers of a list ZanAuth answered. */
    public static function numbers(mixed $value): array
    {
        $numbers = [];
        foreach (is_array($value) ? $value : [] as $entry) {
            if (is_int($entry)) {
                $numbers[] = $entry;
            }
        }
        return $numbers;
    }

    /** @return list<string> */
    public static function strings(mixed $value): array
    {
        $strings = [];
        foreach (is_array($value) ? $value : [] as $entry) {
            if (is_string($entry)) {
                $strings[] = $entry;
            }
        }
        return $strings;
    }

    /**
     * The case of a number ZanAuth answered, or the number as it came when
     * this client has no case for it.
     *
     * @template T of BackedEnum
     *
     * @param class-string<T> $enum
     *
     * @return T|int
     */
    public static function intCase(string $enum, mixed $value): BackedEnum|int
    {
        $number = is_int($value)
            ? $value
            : throw new UnexpectedValueException(
                message: 'ZanAuth answered without a number it always answers.',
            );
        return $enum::tryFrom($number) ?? $number;
    }

    /**
     * The case of a text ZanAuth answered, or the text as it came when
     * this client has no case for it.
     *
     * @template T of BackedEnum
     *
     * @param class-string<T> $enum
     *
     * @return T|string
     */
    public static function stringCase(string $enum, mixed $value): BackedEnum|string
    {
        $text = is_string($value)
            ? $value
            : throw new UnexpectedValueException(
                message: 'ZanAuth answered without a value it always answers.',
            );
        return $enum::tryFrom($text) ?? $text;
    }
}
