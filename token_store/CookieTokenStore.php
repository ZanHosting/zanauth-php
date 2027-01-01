<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\token_store;

use ZanHosting\ZanAuth\_dto\ZanAuthCookies;
use ZanHosting\ZanAuth\_enum\TokenStoreEntry;
use ZanHosting\ZanAuth\_interface\RequestCookies;
use ZanHosting\ZanAuth\_interface\TokenStore;
use function array_key_exists;
use function time;

/**
 * Each entry in its own cookie, ending when it does: the browser holds
 * everything, so it works on any number of machines with nothing set up,
 * and nothing is lost when a server restarts.
 *
 * One store serves one request: what it changes, it also answers for the
 * rest of that request, which the browser's cookies don't yet show. A
 * store kept across requests would answer one user with another's tokens.
 */
final class CookieTokenStore implements TokenStore
{
    /** @var array<string, string|null> This request's changes, by cookie name; null for a forgotten entry. */
    private array $changed = [];

    public function __construct(
        private readonly RequestCookies $requestCookies,
        private readonly ZanAuthCookies $cookieNames = new ZanAuthCookies(),
    ) {}

    public function get(TokenStoreEntry $entry): ?string
    {
        $name = $this->cookieName(entry: $entry);
        return array_key_exists(key: $name, array: $this->changed)
            ? $this->changed[$name]
            : $this->requestCookies->cookie(name: $name);
    }

    /** A cookie per entry has no visitor ID to renew. */
    public function change(
        array $keep = [],
        array $forget = [],
        bool $newSignIn = false,
    ): void {
        foreach ($keep as $item) {
            $name = $this->cookieName(entry: $item->entry);
            BrowserCookie::send(
                name: $name,
                value: $item->value,
                expiresAt: $item->expiresAt,
            );
            $this->changed[$name] = $item->value === '' || $item->expiresAt <= time() ? null : $item->value;
        }
        foreach ($forget as $entry) {
            $name = $this->cookieName(entry: $entry);
            BrowserCookie::forget(name: $name);
            $this->changed[$name] = null;
        }
    }

    private function cookieName(TokenStoreEntry $entry): string
    {
        return match ($entry) {
            TokenStoreEntry::ID_TOKEN => $this->cookieNames->id,
            TokenStoreEntry::ACCESS_TOKEN => $this->cookieNames->access,
            TokenStoreEntry::REFRESH_TOKEN => $this->cookieNames->refresh,
            TokenStoreEntry::CALLBACK => $this->cookieNames->callback,
        };
    }

    /** Never the cookies. */
    public function __debugInfo(): array
    {
        return [
            'cookieNames' => $this->cookieNames,
        ];
    }
}
