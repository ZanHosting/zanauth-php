<?php

// A web app that signs users in. Run `composer install` in the package's folder, set
// ZANAUTH_ISSUER, ZANAUTH_CLIENT_ID, ZANAUTH_CLIENT_SECRET (leave it out for an app without one)
// and ZANAUTH_AUDIENCE, then:
//   php -S localhost:8765 examples/1_web_sign_in.php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use ZanHosting\ZanAuth\token_store\SessionTokenStore;
use ZanHosting\ZanAuth\ZanAuthClient;
use ZanHosting\ZanCrypto\_enum\Algo;
use ZanHosting\ZanJwt\ZanJwt;

// A sign-in can take up to two hours at ZanAuth, so the PHP session has to last longer than that.
ini_set('session.gc_maxlifetime', '7500');
// Secure everywhere except plain http://localhost, where Safari drops Secure cookies.
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => ($_SERVER['HTTP_HOST'] ?? '') !== 'localhost:8765',
]);

// The user's IP address, as this server saw the request come from. Behind a proxy or load balancer, use the address your own proxy recorded, and never a header that a visitor can set.
$clientIp = $_SERVER['REMOTE_ADDR'] ?? null;

$client = new ZanAuthClient(
    jwt: new ZanJwt(),
    issuer: (string)getenv('ZANAUTH_ISSUER'),
    clientId: (string)getenv('ZANAUTH_CLIENT_ID'),
    clientSecret: getenv('ZANAUTH_CLIENT_SECRET') ?: null,
    callbackUrl: 'http://localhost:8765/callback',
    accountCallbackUrl: 'http://localhost:8765/',
    accessAudience: (string)getenv('ZANAUTH_AUDIENCE'),
    clientIp: $clientIp,
    signInAlgos: static fn(): array => [Algo::EdDSA],
    bearerAlgos: static fn(): array => [Algo::EdDSA],
    tokenStore: new SessionTokenStore(),
);

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

function sendTo(?string $url, ?string $why): never
{
    if ($url === null) {
        error_log("ZanAuth: {$why}");
        http_response_code(503);
        exit("Sign-in isn't available right now. Try again in a moment.");
    }
    header("Location: {$url}");
    exit();
}

switch ($path) {
    case '/login':
        sendTo($client->beginLogin(returnTo: '/profile'), $client->lastError);

    case '/start':
        // The app's initiate_login_uri: ZanAuth sends users here, also from an invite link.
        $url = ZanAuthClient::beginLoginFromIssuer(
            iss: $_GET['iss'] ?? null,
            loginHint: $_GET['login_hint'] ?? null,
            inviteKey: $_GET['za_invite_key'] ?? null,
            clientFor: static fn(string $issuer): ?ZanAuthClient => $client->isIssuer(iss: $issuer) ? $client : null,
            returnTo: '/profile',
        );
        if ($url === null && $client->lastError === null) {
            // Nothing was sent: the request named an issuer this app has no client for.
            http_response_code(404);
            exit('Unknown issuer.');
        }
        sendTo($url, $client->lastError);

    case '/callback':
        $returnTo = $client->handleCallback(
            code: $_GET['code'] ?? null,
            state: $_GET['state'] ?? null,
            error: $_GET['error'] ?? null,
            errorDescription: $_GET['error_description'] ?? null,
        );
        if ($returnTo === null) {
            error_log("ZanAuth: {$client->lastError}");
            http_response_code(400);
            exit('The sign-in did not finish. <a href="/login">Try again</a>');
        }
        // A user who canceled comes back with the cancelTo of the sign-in, empty here, since none was passed.
        header('Location: ' . ($returnTo === '' ? '/' : $returnTo));
        break;

    case '/profile':
        // A page that needs a signed-in user. This also refreshes tokens that have expired.
        if (!$client->authenticateUser()) {
            // The stored session is kept after a passing failure, such as an outage, so the next request tries again.
            if ($client->hasStoredSession()) {
                error_log("ZanAuth: {$client->lastError}");
                http_response_code(503);
                exit("We couldn't check your session right now. Reload the page to try again.");
            }
            header('Location: /login');
            break;
        }
        echo
            'Signed in as '
                . htmlspecialchars($client->signedInClaims()->sub)
                . '. <form method="post" action="/logout"><button>Sign out</button></form>';
        break;

    case '/logout':
        // Only this app's own form signs out: another site's POST brings no SameSite=Lax cookie.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$client->hasStoredSession()) {
            header('Location: /');
            break;
        }
        header('Location: ' . ($client->logout(postLogoutRedirectUri: 'http://localhost:8765/', state: '') ?? '/'));
        break;

    case '/':
        echo $client->hasStoredSession() ? '<a href="/profile">Your page</a>' : '<a href="/login">Sign in</a>';
        break;

    default:
        http_response_code(404);
}
