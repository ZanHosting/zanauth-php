<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\token_store;

use ZanHosting\ZanAuth\_dto\ZanAuthCookies;
use ZanHosting\ZanAuth\_enum\TokenStoreEntry;
use ZanHosting\ZanAuth\_interface\RequestCookies;
use ZanHosting\ZanAuth\_interface\TokenStore;
use ZanHosting\ZanAuth\token_store\_dto\TokenStoreRecord;
use ZanHosting\ZanCache\_interface\ZanCache;
use ZanHosting\ZanUtils\ZanUtils;
use function random_bytes;
use function time;

/**
 * Everything in a cache, as one record per visitor; the browser holds
 * only a random visitor ID in a cookie (ZanAuthCookies::$store). Use a
 * cache every machine shares (Redis, Memcached): one that lives on a
 * single machine signs a visitor out when their next request lands on
 * another, and a cache that lets values go signs them out too. A request
 * reads the record once and writes it once per change. The cache holds the
 * record as a plain array (TokenStoreRecord::toArray()), which every cache
 * can hold.
 * An ID the cache has no record for is never taken up: the next write
 * gets a new one, as does every finished sign-in.
 */
final class CacheTokenStore implements TokenStore
{
    private const string KEY_PREFIX = 'zanauth_tokens:v2:';

    /** This request's record, read at the first use. */
    private ?TokenStoreRecord $record = null;

    /** The visitor ID the record is kept under; null until it has one. */
    private ?string $visitorId = null;

    public function __construct(
        private readonly ZanCache $cache,
        private readonly RequestCookies $requestCookies,
        private readonly ZanAuthCookies $cookieNames = new ZanAuthCookies(),
    ) {}

    public function get(TokenStoreEntry $entry): ?string
    {
        return $this->record()->value(entry: $entry, now: time());
    }

    public function change(
        array $keep = [],
        array $forget = [],
        bool $newSignIn = false,
    ): void {
        $now = time();
        $record = $this->record()->changed(
            keep: $keep,
            forget: $forget,
            now: $now,
        );
        $this->record = $record;
        if (
            $this->visitorId !== null
            && (
                $newSignIn
                || $record->items === []
            )
        ) {
            $this->cache->delete(key: self::KEY_PREFIX . $this->visitorId);
            $this->visitorId = null;
        }
        if ($record->items === []) {
            BrowserCookie::forget(name: $this->cookieNames->store);
            return;
        }
        $this->visitorId ??= ZanUtils::base64UrlEncode(
            data: random_bytes(length: 32),
        );
        $endsAt = $record->endsAt();
        $this->cache->set(
            key: self::KEY_PREFIX . $this->visitorId,
            value: $record->toArray(),
            ttl: $endsAt - $now,
        );
        BrowserCookie::send(
            name: $this->cookieNames->store,
            value: $this->visitorId,
            expiresAt: $endsAt,
        );
    }

    private function record(): TokenStoreRecord
    {
        if ($this->record !== null) {
            return $this->record;
        }
        $visitorId = $this->requestCookies->cookie(name: $this->cookieNames->store);
        $kept = $visitorId === null
            ? null
            : TokenStoreRecord::fromArray(
                kept: $this->cache->get(
                    key: self::KEY_PREFIX . $visitorId,
                ),
            );
        if ($kept === null) {
            return $this->record = new TokenStoreRecord();
        }
        $this->visitorId = $visitorId;
        return $this->record = $kept;
    }

    /** Never the cookies, the visitor ID or the tokens. */
    public function __debugInfo(): array
    {
        return [
            'cookieNames' => $this->cookieNames,
        ];
    }
}
