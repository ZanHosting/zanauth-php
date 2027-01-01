<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\token_store;

use SensitiveParameter;
use function setcookie;
use function time;

/**
 * The token stores' cookies: host-only, HTTPS-only, unreadable to
 * JavaScript, and Lax against cross-site writes.
 *
 * @internal
 */
final class BrowserCookie
{
    public static function send(
        string $name,
        #[SensitiveParameter] string $value,
        int $expiresAt,
    ): void {
        setcookie($name, $value, [
            'expires' => $expiresAt,
            'path' => '/',
            'secure' => true,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    public static function forget(string $name): void
    {
        self::send(name: $name, value: '', expiresAt: time() - 86400);
    }
}
