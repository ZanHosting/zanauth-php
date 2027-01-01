<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\token_store;

use ZanHosting\ZanAuth\_enum\TokenStoreEntry;
use ZanHosting\ZanAuth\_interface\TokenStore;
use ZanHosting\ZanAuth\token_store\_dto\TokenStoreRecord;
use function session_regenerate_id;
use function time;

/**
 * Everything in the application's PHP session, under one key, so it
 * reaches every machine the application's own sessions reach. The
 * application starts the session before the client is used. A finished sign-in renews the session's
 * ID, as any sign-in should.
 *
 * The session has to outlast a sign-in, which can take up to two hours at
 * ZanAuth. PHP ends an idle session after `session.gc_maxlifetime`, 1,440
 * seconds by default, and a person coming back later than that finds
 * their sign-in gone. Set it, and the session cookie's own lifetime if it
 * has one, to at least 7,500 seconds.
 */
final readonly class SessionTokenStore implements TokenStore
{
    public function __construct(private string $sessionKey = 'zanauth_tokens') {}

    public function get(TokenStoreEntry $entry): ?string
    {
        $record = $_SESSION[$this->sessionKey] ?? null;
        return $record instanceof TokenStoreRecord
            ? $record->value(
                entry: $entry,
                now: time(),
            ) : null;
    }

    public function change(
        array $keep = [],
        array $forget = [],
        bool $newSignIn = false,
    ): void {
        $record = $_SESSION[$this->sessionKey] ?? null;
        $record = ($record instanceof TokenStoreRecord
            ? $record
            : new TokenStoreRecord())->changed(
            keep: $keep,
            forget: $forget,
            now: time(),
        );
        if ($newSignIn) {
            session_regenerate_id(delete_old_session: true);
        }
        if ($record->items === []) {
            unset($_SESSION[$this->sessionKey]);
        } else {
            $_SESSION[$this->sessionKey] = $record;
        }
    }
}
