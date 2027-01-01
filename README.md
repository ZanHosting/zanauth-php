# ZanAuth for PHP

`zanhosting/zanauth` is the PHP client library for [ZanAuth](https://zanauth.com). With it, a PHP app signs users in, protects its APIs, gets tokens for programs, and manages its organization through the customer-area API.

ZanAuth implements standard OpenID Connect, so any OpenID Connect library works with it too. This one takes care of the parts that are easy to get wrong, such as PKCE, `state`, `nonce`, token verification and refreshing.

## Install

```sh
composer require zanhosting/zanauth
```

It needs PHP 8.5 or newer with `ext-curl`, `ext-ctype`, `ext-filter`, `ext-hash`, `ext-mbstring`, `ext-openssl` and `ext-sodium`. `ext-session` is needed for `SessionTokenStore`. Composer installs the ZanHosting packages it uses.

## Before you start

Create a server app in ZanAuth, which comes with a client secret, and register the addresses the web example uses:

- **Redirect URI:** `http://localhost:8765/callback`, where users return after signing in.
- **Sign-out redirect URI:** `http://localhost:8765/`, where users return after signing out.
- **Initiate login URI**, if you want ZanAuth to start sign-ins, as for invites: your app's start page, such as `https://app.example.com/start`. ZanAuth takes only an HTTPS address here, so put HTTPS in front of the example's `/start` address to use this.

ZanAuth matches addresses exactly, including the trailing slash. An app without a client secret works as well; leave `ZANAUTH_CLIENT_SECRET` out.

The examples are in the repository, not in the installed package: get it with `git clone https://github.com/zanhosting/zanauth-php`, then run `composer install` in it. Each sample below is a piece of one of them.

## Sign users in

### The client

One `ZanAuthClient` serves one request. It is made in full here, from [examples/1_web_sign_in.php](examples/1_web_sign_in.php):

```php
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
```

- `signInAlgos` and `bearerAlgos` name the algorithm chosen in your organization's settings. Every organization starts with EdDSA, and a token signed with any other one is refused. Before you change it in ZanAuth, list both here, the old one and the new one, so nobody's sign-in fails while ZanAuth still uses both. Take the old one out once the settings page shows no upcoming change and no longer lists the old algorithm as accepted.
- `clientIp` is the user's IP address, which ZanAuth checks a sign-in, a refresh and a static key against. Pass `null` only if your app never sees the user's own request. A value that is no IP address is refused before anything is sent. ZanAuth uses it only when your app has a client secret.
- An app without a client secret passes `clientSecret: null`: it signs in with PKCE alone, and refreshes and signs out like any other. It can't check a static key a program sends it.
- `accessAudience` is your app's audience value, shown on its page in ZanAuth.
- `tokenStore` is required; the client chooses none for you. Use `SessionTokenStore` when your app starts a PHP session, and `CookieTokenStore` otherwise. A PHP session has to outlast a sign-in, which can take up to two hours at ZanAuth, so set `session.gc_maxlifetime` (1,440 seconds by default), and the session cookie's own lifetime if it has one, to at least 7,500 seconds. `CookieTokenStore` and `CacheTokenStore` are given the browser's cookies as a `RequestCookies`. `CookieTokenStore` sets its cookies `Secure`, so it needs HTTPS.

### Sign-in and the callback

`beginLogin()` gives the address to send the browser to, and `handleCallback()` finishes the sign-in when it comes back:

```php
case '/login':
    sendTo($client->beginLogin(returnTo: '/profile'), $client->lastError);
```

The web example sends the browser there with this function. A null address means the sign-in couldn't start:

```php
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
```

```php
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
```

`returnTo` and `cancelTo` come back exactly as `beginLogin()` was given them. Pass only a path you chose yourself, never one taken from the request, and check it before you redirect to it.

### A page that needs a signed-in user

```php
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
```

`signedInClaims()` also answers what the user may do: `can('items:write', 'item:123')`.

### Sign out

Sign out on a POST from your own page, so a link on another site can't sign the user out:

```php
case '/logout':
    // Only this app's own form signs out: another site's POST brings no SameSite=Lax cookie.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$client->hasStoredSession()) {
        header('Location: /');
        break;
    }
    header('Location: ' . ($client->logout(postLogoutRedirectUri: 'http://localhost:8765/', state: '') ?? '/'));
```

### A sign-in that ZanAuth starts

An app that registers an `initiate_login_uri` is asked to sign a user in: ZanAuth sends their browser there with `iss` and `login_hint`. An invite link also leads there and carries `za_invite_key`. Pass it on, or the invited user can't sign up.

```php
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
```

With several organizations, `clientFor` gives the client of the issuer asked about, and `null` for one your app doesn't know. The answer is `null`, with nothing sent, for an unknown issuer.

### Handing the client the request yourself

`PhpRequestInput` is the plain adapter: it reads `$_COOKIE` and `$_SERVER['HTTP_AUTHORIZATION']`. An application that has its own router or request object implements `RequestCookies` (one method, `cookie(string $name): ?string`, returning null for a cookie that was not sent or is empty) and passes the `Authorization` value itself:

```php
<?php

declare(strict_types=1);

use ZanHosting\ZanAuth\_interface\RequestCookies;

final readonly class MyRequestCookies implements RequestCookies
{
    /** @param array<string, string> $cookies */
    public function __construct(private array $cookies) {}

    public function cookie(string $name): ?string
    {
        $value = $this->cookies[$name] ?? null;
        return $value !== null && $value !== '' ? $value : null;
    }
}

// $tokenStore: new CookieTokenStore(requestCookies: new MyRequestCookies($request->cookies))
// $client->authenticateBearer(authorization: $request->header('Authorization'));
```

## Check a token your app receives

`authenticateBearer()` takes the `Authorization` header and accepts an access token or a static key. From [examples/2_protect_api.php](examples/2_protect_api.php):

```php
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
```

The client there is made like the one above, with `accessAudience` set to the API's audience and empty callback addresses, and a `CookieTokenStore` it never uses.

## Call an API with your program's own token

`ZanAuthMachineClient` gets a token with a machine's client secret or a signing key (`M2mClientCredential::signedStatement()`). You add either one on the machine's page in ZanAuth, which takes the Credentials manager role, assigned on the organization's Team page. With a static key (`M2mClientCredential::staticKey()`) it fetches no token: it sends the key itself, and `issuer` and `resource` aren't used. From [examples/3_machine_token.php](examples/3_machine_token.php):

```php
// The token is cached and replaced shortly before it expires, so ask for it before every call.
$machine = new ZanAuthMachineClient(
    jwt: new ZanJwt(),
    issuer: (string)getenv('ZANAUTH_ISSUER'),
    resource: (string)getenv('ZANAUTH_AUDIENCE'),
    credential: $credential,
);

$token = $machine->accessToken();
```

It caches the token in the `ZanCache` you give it, or the one `ZanCacheDetector::detect()` finds, and gets the next one shortly before it expires, so only one worker asks at a time. When an API refuses a token that hasn't expired, `dropRefused($token)` forgets it, at most once a minute for everyone who shares the cache, so the next call gets a new one. `ZanKmsClient` and `ZanAuthCustomerArea` do this themselves on HTTP 401; the refused call isn't sent again.

## The customer-area API

It manages your organization: apps, roles, plans, invites and more. You call it with a static key of your own ZanAuth account, which you create under **Advanced** on your account page. The key is sent as it is. From [examples/4_manage_api.php](examples/4_manage_api.php):

```php
// The customer-area API is on ZanAuth itself. A static key is sent as it is: no token is fetched,
// and `issuer` and `resource` play no part.
$machine = new ZanAuthMachineClient(
    jwt: new ZanJwt(),
    issuer: 'https://auth.zanauth.com',
    resource: 'https://zanauth.com',
    credential: M2mClientCredential::staticKey((string)getenv('ZANAUTH_KEY')),
);
$connection = new CustomerAreaConnection(origin: 'https://zanauth.com', tokens: $machine);
$galaxyId = (int)getenv('ZANAUTH_GALAXY_ID');
$solarSystemId = (int)getenv('ZANAUTH_SOLAR_SYSTEM_ID');
```

Each part of the API has its own class, such as `ZanAuthPlanets` for apps and `ZanAuthRoles`. Every call answers what ZanAuth answered, typed, or a `CustomerAreaRefusal` with its status and message.

Reading:

```php
// Each call returns ZanAuth's response, or a CustomerAreaRefusal explaining why it was refused.
function answered(mixed $answer): mixed
{
    if ($answer instanceof CustomerAreaRefusal) {
        fwrite(STDERR, "ZanAuth refused the call ({$answer->status}): {$answer->message}\n");
        exit(1);
    }
    return $answer;
}

// Reading.
$apps = answered(new ZanAuthPlanets($connection, $galaxyId, $solarSystemId)->list());
foreach ($apps->rows as $app) {
    echo $app->displayName, "\n";
}
```

Creating, which answers the new record's ID, and changing:

```php
$roles = new ZanAuthRoles($connection, $galaxyId, $solarSystemId);

// Creating. The answer is the new role's ID. The idempotency key makes a repeated send create one role.
$roleId = answered($roles->create(roleName: 'example-role', idempotencyKey: bin2hex(random_bytes(16))));
echo "Created role {$roleId}\n";

// Changing.
answered($roles->update(roleId: $roleId, roleName: 'example-role-renamed'));
```

`ZanAuthCustomerArea` has, in one place, the calls an app usually needs for the targets its users hold roles on, such as `target()` and `offerRoles()`:

```php
// The calls an app usually needs for the targets its users hold roles on are in one class.
$area = new ZanAuthCustomerArea(
    origin: 'https://zanauth.com',
    galaxyId: $galaxyId,
    solarSystemId: $solarSystemId,
    tokens: $machine,
);
foreach (answered($area->targetTypes()) as $targetType) {
    echo $targetType->code, "\n";
}
```

## Good to know

- ZanAuth may add new values over time, such as another subscription state, username rule or kind of credential. One this version doesn't know is returned as its raw `int` or `string` instead of the enum case, so handle that beside the cases.
- Secrets are left out of error traces and of what `var_dump()` and `print_r()` show. `var_export()`, `serialize()` and your own logging of a property are not covered.
- `ZanAuthCustomerArea::setTargetMemberRoles(mustKeepRoleId: ...)` makes ZanAuth refuse to take that role from its last holder on the target, so the target is never left without anyone holding that role.
- **Public addresses only.** Each of these takes the constructor option `publicAddressesOnly`, `true` by default: the issuer and the endpoints it reaches must be public (HTTPS on port 443, a DNS name, no proxy). Pass `publicAddressesOnly: false` by name only for an issuer of your own at an internal address.
  - `ZanAuthClient`: the issuer's discovery document and keys, and the token calls.
  - `ZanAuthMachineClient`: the issuer's discovery document and the token endpoint.
  - `ZanAuthCustomerArea`: the customer-area calls to `origin`.
- Failures on `ZanAuthClient` return `false`/`null` and populate `$lastError` (and `$serverError` for raw RFC 6749 `{error}` codes). Stored tokens are cleared only on `invalid_grant`.
- `KeyFileSigner` implements `zanjwt`'s `StatementSigner` interface using a local private key file and `openssl_sign()`.
