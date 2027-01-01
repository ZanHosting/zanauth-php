<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth;

use ZanHosting\ZanAuth\_interface\RequestCookies;
use function is_string;

/**
 * What the client library acts on, read from PHP's globals: for an
 * application with no router of its own to hand it over. An application
 * whose framework declares and filters its input passes that instead.
 */
final readonly class PhpRequestInput implements RequestCookies
{
    /** The request's Authorization header, or null when not sent. */
    public function authorization(): ?string
    {
        $value = $_SERVER['HTTP_AUTHORIZATION'] ?? null;
        return is_string(value: $value) && $value !== '' ? $value : null;
    }

    public function cookie(string $name): ?string
    {
        $value = $_COOKIE[$name] ?? null;
        return is_string(value: $value) && $value !== '' ? $value : null;
    }
}
