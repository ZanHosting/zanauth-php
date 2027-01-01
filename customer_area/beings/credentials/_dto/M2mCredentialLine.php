<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\beings\credentials\_dto;

use ZanHosting\ZanAuth\_enum\M2mCredentialKind;
use ZanHosting\ZanAuth\customer_area\AnswerValues;

/**
 * What `ZanAuthBeingCredentials::allowBrowserSignIn()` answers (`M2mCredentialLine` in the API
 * document).
 */
final readonly class M2mCredentialLine
{
    /** @internal */
    public function __construct(
        /** The credential's ID, which is also its client_id. */
        public int $clientId,
        /**
         * The credential type: a static key sent with each request, a client secret exchanged at the token
         * endpoint, or a public key used to verify signed client assertions at the token endpoint.
         */
        public M2mCredentialKind|string $kind,
        /** Display label for the credential type: Static key, Client secret, or Public key. */
        public string $kindLabel,
        /** The credential's name, such as the program that uses it. */
        public string $name,
        /** The IP ranges the credential can be used from, in CIDR notation, one per line. Empty means anywhere. */
        public string $ipRanges,
        /**
         * Human-readable label for where the credential can be used: its allowed IP ranges, or "from
         * anywhere".
         */
        public string $ipRangesLabel,
        /**
         * The path to send a DELETE request to revoke this credential. It ends with ?_method=DELETE so a form
         * can submit it via POST.
         */
        public string $revokeUrl,
        /**
         * Whether an administrator allowed this public key to sign its being in at a browser. Always false for
         * static keys and client secrets.
         */
        public bool $browserSignInAllowed,
        /**
         * When the credential ends, as the page shows it, for example "Ends on 8 Jun 2027", "Ends in 3 days"
         * or "Ended yesterday".
         */
        public string $expiresLabel,
        /**
         * True when the credential ends within 7 days or has ended, and its machine has a newer enabled
         * credential of the same kind that ends later or never. Expiration reminders leave such a credential
         * out. Always false for a credential that ends more than 7 days from now.
         */
        public bool $replacedByNewer,
        /**
         * Where a POST allows this public key to be used to sign in at a browser. Null for a static key or
         * client secret, for a key that is already allowed, and for a key of your own.
         */
        public ?string $allowBrowserSignInUrl = null,
        /**
         * Where a POST with _method=DELETE stops this public key from being used to sign in at a browser, and
         * ends the browser sessions a private key started for this being. Null if this key is not allowed to
         * sign in at a browser.
         */
        public ?string $stopBrowserSignInUrl = null,
        /** When the credential stops working, in Unix seconds. Null if it does not expire. */
        public ?int $expiresAt = null,
        /**
         * Whole days from today to the day the credential ends, counted in UTC. 0 means it ends today and -1
         * means it ended yesterday. Null if it does not expire.
         */
        public ?int $daysLeft = null,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            clientId: AnswerValues::requiredId(value: $answer['client_id'] ?? null),
            kind: AnswerValues::stringCase(enum: M2mCredentialKind::class, value: $answer['kind'] ?? null),
            kindLabel: AnswerValues::requiredText(value: $answer['kind_label'] ?? null),
            name: AnswerValues::requiredText(value: $answer['name'] ?? null),
            ipRanges: AnswerValues::requiredText(value: $answer['ip_ranges'] ?? null),
            ipRangesLabel: AnswerValues::requiredText(value: $answer['ip_ranges_label'] ?? null),
            revokeUrl: AnswerValues::requiredText(value: $answer['revoke_url'] ?? null),
            browserSignInAllowed: AnswerValues::requiredFlag(value: $answer['browser_sign_in_allowed'] ?? null),
            expiresLabel: AnswerValues::requiredText(value: $answer['expires_label'] ?? null),
            replacedByNewer: AnswerValues::requiredFlag(value: $answer['replaced_by_newer'] ?? null),
            allowBrowserSignInUrl: AnswerValues::text(value: $answer['allow_browser_sign_in_url'] ?? null),
            stopBrowserSignInUrl: AnswerValues::text(value: $answer['stop_browser_sign_in_url'] ?? null),
            expiresAt: AnswerValues::number(value: $answer['expires_at'] ?? null),
            daysLeft: AnswerValues::number(value: $answer['days_left'] ?? null),
        );
    }
}
