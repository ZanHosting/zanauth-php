<?php

// An API that checks the token it is sent, a user's or a machine's. Set ZANAUTH_ISSUER,
// ZANAUTH_CLIENT_ID, ZANAUTH_CLIENT_SECRET (needed to check static keys) and ZANAUTH_AUDIENCE,
// then:
//   php -S localhost:8766 examples/2_protect_api.php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use ZanHosting\ZanAuth\PhpRequestInput;
use ZanHosting\ZanAuth\token_store\CookieTokenStore;
use ZanHosting\ZanAuth\ZanAuthClient;
use ZanHosting\ZanCrypto\_enum\Algo;
use ZanHosting\ZanJwt\ZanJwt;

$input = new PhpRequestInput();

// An API signs nobody in, so it has no callback addresses.
$client = new ZanAuthClient(
    jwt: new ZanJwt(),
    issuer: (string)getenv('ZANAUTH_ISSUER'),
    clientId: (string)getenv('ZANAUTH_CLIENT_ID'),
    clientSecret: getenv('ZANAUTH_CLIENT_SECRET') ?: null,
    callbackUrl: '',
    accountCallbackUrl: '',
    accessAudience: (string)getenv('ZANAUTH_AUDIENCE'),
    clientIp: $_SERVER['REMOTE_ADDR'] ?? null,
    signInAlgos: static fn(): array => [Algo::EdDSA],
    bearerAlgos: static fn(): array => [Algo::EdDSA],
    tokenStore: new CookieTokenStore(requestCookies: $input),
);

header('Content-Type: application/json');
if (!$client->authenticateBearer(authorization: $input->authorization())) {
    http_response_code(401);
    header('WWW-Authenticate: Bearer');
    if ($client->lastError !== null) {
        error_log("ZanAuth: {$client->lastError}");
    }
    echo json_encode(['error' => 'invalid_token']);
    return;
}
$claims = $client->bearerClaims;
echo json_encode(['subject' => $claims->sub, 'may_write' => $claims->can('items:write')]);
