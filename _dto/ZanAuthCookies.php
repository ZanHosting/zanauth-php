<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\_dto;

/**
 * The browser cookie names the token stores use: the cookie store's one
 * per entry, and the cache store's one holding a visitor's ID. The
 * defaults work as they are; pass other names only when they must differ.
 * A route's security scheme declares the access-token cookie from the
 * same defaults, so the spec and the client agree.
 */
final readonly class ZanAuthCookies
{
    public function __construct(
        public string $id = 'auth-id-token',
        public string $access = 'auth-access-token',
        public string $refresh = 'auth-refresh',
        public string $callback = 'auth-callback',
        public string $store = 'auth-store',
    ) {}
}
