<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\_dto;

use ZanHosting\ZanJwt\_enum\JwtClaim;
use function is_string;

/** An ID token's claims: who signed in, when, and the profile claims its scopes released. */
final readonly class IdTokenClaims extends RegisteredClaims
{
    public ?int $auth_time;
    public ?string $nonce;
    public ?string $preferred_username;
    public ?string $given_name;
    public ?string $family_name;
    public ?string $email;
    public ?bool $email_verified;
    /** The language the person chose, a BCP 47 tag (OpenID Connect's `locale`: es-419, de, pt-BR); null when they chose none, or the scopes did not release it. */
    public ?string $locale;
    /** The time zone the person chose, an IANA name (OpenID Connect's `zoneinfo`: Europe/Helsinki); null when they chose none, or the scopes did not release it. */
    public ?string $zoneinfo;

    /** @param array<string, mixed> $claims Verified ID token claims. */
    public function __construct(array $claims)
    {
        parent::__construct(claims: $claims);
        $this->auth_time = $claims[JwtClaim::AUTH_TIME->value] ?? null;
        $this->nonce = $claims[JwtClaim::NONCE->value] ?? null;
        $this->preferred_username = $claims[JwtClaim::PREFERRED_USERNAME->value] ?? null;
        $this->given_name = $claims[JwtClaim::GIVEN_NAME->value] ?? null;
        $this->family_name = $claims[JwtClaim::FAMILY_NAME->value] ?? null;
        $this->email = $claims[JwtClaim::EMAIL->value] ?? null;
        $this->email_verified = $claims[JwtClaim::EMAIL_VERIFIED->value] ?? null;
        $this->locale = $claims[JwtClaim::LOCALE->value] ?? null;
        $zoneinfo = $claims[JwtClaim::ZONEINFO->value] ?? null;
        $this->zoneinfo = is_string(value: $zoneinfo) ? $zoneinfo : null;
    }
}
