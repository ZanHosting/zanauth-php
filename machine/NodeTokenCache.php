<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\machine;

use SensitiveParameter;
use ZanHosting\ZanAuth\_dto\HeldToken;
use ZanHosting\ZanCache\_interface\ZanCache;
use function hash_equals;
use function hrtime;
use function time;
use function usleep;

/**
 * An access token held in the cache for every worker that shares it.
 * Shortly before it ends one worker gets the next, while the others go on
 * using the one held. A worker that finds none held while another is
 * getting one waits for it, looking again every little while, and gets
 * one itself if the other gave up, so a node that starts cold or sat idle
 * past a token's end answers every request, not only the first. The cache
 * holds the token as a plain array (HeldToken::toArray()), which every
 * cache can hold.
 *
 * @internal
 */
final readonly class NodeTokenCache
{
    /** How long a waiting worker sleeps before it looks again. */
    private const int WAIT_MICROSECONDS = 50_000;

    /**
     * @param int $refreshSeconds A token this close to its end is replaced.
     * @param int $lockSeconds How long one worker holds the right to get
     *     the next token, and how long another waits for it.
     */
    public function __construct(
        private ZanCache $cache,
        private string $cacheKey,
        private int $refreshSeconds,
        private int $lockSeconds,
    ) {}

    /**
     * The token held, or a new one from `$mint`; null when none could be
     * had in time.
     *
     * @param callable(int): ?HeldToken $mint A new token, given the time now.
     */
    public function token(callable $mint): ?string
    {
        $lockKey = $this->cacheKey . ':lock';
        $waitEndsAt =
            hrtime(as_number: true)
            + (
                $this->lockSeconds
                * 1_000_000_000
            );
        while (true) {
            $now = time();
            $held = HeldToken::fromArray(
                kept: $this->cache->get(key: $this->cacheKey),
            );
            $usable = $held !== null && $held->expiresAt > $now;
            if ($usable && $held->expiresAt - $now > $this->refreshSeconds) {
                return $held->token;
            }
            if ($this->cache->add(
                key: $lockKey,
                value: 1,
                ttl: $this->lockSeconds,
            )) {
                $minted = $mint($now);
                if ($minted !== null) {
                    $this->cache->set(
                        key: $this->cacheKey,
                        value: $minted->toArray(),
                        ttl: $minted->expiresAt - $now,
                    );
                }
                $this->cache->delete(key: $lockKey);
                return $minted->token ?? ($usable ? $held->token : null);
            }
            if ($usable) {
                return $held->token;
            }
            if (hrtime(as_number: true) >= $waitEndsAt) {
                return null;
            }
            usleep(microseconds: self::WAIT_MICROSECONDS);
        }
    }

    /**
     * Forget `$token`, which the API refused before its end (it was signed
     * with a key the API does not hold yet, or the clocks disagree), so the
     * next token() gets a new one. Only while it is still the one held:
     * another worker may have put a new one in its place already, and that
     * one stays.
     */
    public function drop(#[SensitiveParameter] string $token): void
    {
        $held = HeldToken::fromArray(
            kept: $this->cache->get(key: $this->cacheKey),
        );
        if (
            $held !== null
            && hash_equals(known_string: $held->token, user_string: $token)
        ) {
            $this->cache->delete(key: $this->cacheKey);
        }
    }
}
