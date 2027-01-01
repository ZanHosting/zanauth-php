<?php

// A program that calls an API with its own token. Create a machine in ZanAuth, give it a role in the
// API, and add a client secret to it. Set ZANAUTH_ISSUER, ZANAUTH_CLIENT_ID,
// ZANAUTH_CLIENT_SECRET, ZANAUTH_AUDIENCE (the API's) and EXAMPLE_API_URL (such as
// http://localhost:8766/, where 2_protect_api.php listens), then:
//   php examples/3_machine_token.php
// With ZANAUTH_KEY_FILE, an unencrypted Ed25519 private key in PEM form, it signs in with that key
// instead of the secret.
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use ZanHosting\ZanAuth\machine\KeyFileSigner;
use ZanHosting\ZanAuth\machine\M2mClientCredential;
use ZanHosting\ZanAuth\ZanAuthMachineClient;
use ZanHosting\ZanCrypto\_enum\Algo;
use ZanHosting\ZanJwt\ZanJwt;

$clientId = (string)getenv('ZANAUTH_CLIENT_ID');
$keyFile = getenv('ZANAUTH_KEY_FILE');
$credential = $keyFile
    ? M2mClientCredential::signedStatement(
        $clientId,
        new KeyFileSigner(Algo::EdDSA, (string)file_get_contents($keyFile)),
    )
    : M2mClientCredential::clientSecret(clientId: $clientId, secret: (string)getenv('ZANAUTH_CLIENT_SECRET'));

// The token is cached and replaced shortly before it expires, so ask for it before every call.
$machine = new ZanAuthMachineClient(
    jwt: new ZanJwt(),
    issuer: (string)getenv('ZANAUTH_ISSUER'),
    resource: (string)getenv('ZANAUTH_AUDIENCE'),
    credential: $credential,
);

$token = $machine->accessToken();
if ($token === null) {
    fwrite(STDERR, "No token. Check the client ID, the secret or key, and the audience.\n");
    exit(1);
}

$context = stream_context_create(['http' => [
    'header' => "Authorization: Bearer {$token}\r\n",
    'ignore_errors' => true,
    // A redirect would send the token on to another address.
    'follow_location' => 0,
]]);
echo file_get_contents((string)getenv('EXAMPLE_API_URL'), false, $context), "\n";
