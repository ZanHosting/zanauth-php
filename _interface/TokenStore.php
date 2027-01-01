<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\_interface;

use ZanHosting\ZanAuth\_dto\TokenStoreItem;
use ZanHosting\ZanAuth\_enum\TokenStoreEntry;

/**
 * Where the ZanAuth client keeps a visitor's tokens and the sign-in under
 * way between their requests: in cookies (CookieTokenStore), the PHP
 * session (SessionTokenStore), or a cache shared by every machine
 * (CacheTokenStore). A store answers one request, as the client does.
 */
interface TokenStore
{
    /** What is kept for `entry`, or null when nothing is or it has ended. */
    public function get(TokenStoreEntry $entry): ?string;

    /**
     * Keep the items and forget the entries, in one write. A sign-in that
     * just finished (`newSignIn`) also gets a new visitor ID where the
     * store has one, so an ID planted before the sign-in is worthless.
     *
     * @param list<TokenStoreItem> $keep
     * @param list<TokenStoreEntry> $forget
     */
    public function change(
        array $keep = [],
        array $forget = [],
        bool $newSignIn = false,
    ): void;
}
