<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\_interface;

/**
 * The cookies the browser sent with this request, as the application
 * hands them to the token stores: the client library never reads them
 * itself. PhpRequestInput reads PHP's globals, for an application with
 * no router of its own.
 */
interface RequestCookies
{
    /** One cookie's value; null when it was not sent or is empty. */
    public function cookie(string $name): ?string;
}
