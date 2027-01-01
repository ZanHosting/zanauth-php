<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\token_store\_dto;

use SensitiveParameter;
use ZanHosting\ZanAuth\_dto\TokenStoreItem;
use ZanHosting\ZanAuth\_enum\TokenStoreEntry;
use function array_filter;
use function array_map;
use function array_values;
use function is_array;
use function is_int;
use function is_string;
use function max;

/**
 * Everything one visitor has kept, as a server-side store holds it: one
 * read and one write however many entries a request touches.
 *
 * @internal
 */
final readonly class TokenStoreRecord
{
    /** @param array<string, TokenStoreItem> $items By their entry's value. */
    public function __construct(public array $items = []) {}

    public function value(TokenStoreEntry $entry, int $now): ?string
    {
        $item = $this->items[$entry->value] ?? null;
        return $item !== null && $item->expiresAt > $now ? $item->value : null;
    }

    /**
     * The record with the items kept and the entries forgotten; what has
     * ended is left out.
     *
     * @param list<TokenStoreItem> $keep
     * @param list<TokenStoreEntry> $forget
     */
    public function changed(array $keep, array $forget, int $now): self
    {
        $items = array_filter(
            array: $this->items,
            callback: static fn(TokenStoreItem $item): bool => (
                $item->expiresAt
                > $now
            ),
        );
        foreach ($forget as $entry) {
            unset($items[$entry->value]);
        }
        foreach ($keep as $item) {
            $items[$item->entry->value] = $item;
        }
        return new self(items: $items);
    }

    /**
     * The record as a cache keeps it: plain values only, which every cache
     * can hold.
     *
     * @return list<array{entry: string, value: string, expiresAt: int}>
     */
    public function toArray(): array
    {
        return array_values(
            array: array_map(
                callback: static fn(TokenStoreItem $item): array => [
                    'entry' => $item->entry->value,
                    'value' => $item->value,
                    'expiresAt' => $item->expiresAt,
                ],
                array: $this->items,
            ),
        );
    }

    /** The record a cache kept (toArray()); null when it is not one. */
    public static function fromArray(#[SensitiveParameter] mixed $kept): ?self
    {
        if (!is_array(value: $kept)) {
            return null;
        }
        $items = [];
        foreach ($kept as $item) {
            $entry = is_array(value: $item) && is_string(value: $item['entry'] ?? null)
                ? TokenStoreEntry::tryFrom(value: $item['entry'])
                : null;
            $value = $item['value'] ?? null;
            $expiresAt = $item['expiresAt'] ?? null;
            if (
                $entry === null
                || !is_string(value: $value)
                || !is_int(value: $expiresAt)
            ) {
                return null;
            }
            $items[$entry->value] = new TokenStoreItem(
                entry: $entry,
                value: $value,
                expiresAt: $expiresAt,
            );
        }
        return new self(items: $items);
    }

    /** When the last item ends: the record's own end; 0 when it is empty. */
    public function endsAt(): int
    {
        $endsAt = 0;
        foreach ($this->items as $item) {
            $endsAt = max($endsAt, $item->expiresAt);
        }
        return $endsAt;
    }
}
