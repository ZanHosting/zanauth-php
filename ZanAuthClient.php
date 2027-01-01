<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth;

use Closure;
use SensitiveParameter;
use Uri\InvalidUriException;
use ZanHosting\ZanAuth\_dto\AccessTokenClaims;
use ZanHosting\ZanAuth\_dto\IdTokenClaims;
use ZanHosting\ZanAuth\_dto\TokenStoreItem;
use ZanHosting\ZanAuth\_dto\UserTokens;
use ZanHosting\ZanAuth\_enum\CodeChallengeMethod;
use ZanHosting\ZanAuth\_enum\TokenStoreEntry;
use ZanHosting\ZanAuth\_interface\TokenStore;
use ZanHosting\ZanCrypto\_enum\Algo;
use ZanHosting\ZanCrypto\_enum\AlgoPair;
use ZanHosting\ZanJwt\_dto\OpenIdConfiguration;
use ZanHosting\ZanJwt\ZanJwt;
use ZanHosting\ZanUtils\ZanUtils;
use function count;
use function explode;
use function filter_var;
use function hash_equals;
use function http_build_query;
use function is_array;
use function is_int;
use function is_string;
use function random_bytes;
use function rtrim;
use function str_contains;
use function str_ends_with;
use function str_starts_with;
use function strlen;
use function substr;
use function time;
use const FILTER_VALIDATE_IP;
use const PHP_QUERY_RFC3986;

/**
 * ZanAuth relying-party client: the user code flow, and a program's
 * bearer credential as the API it calls checks it.
 * The client talks to the request itself: it reads the Authorization
 * header, and keeps the visitor's tokens and a sign-in under way in its
 * token store: the one given, else the PHP session when the application
 * has started one, else cookies. Callers check the answer and read the held
 * identity; there is nothing to pass in or apply. Failures return
 * false/null and say why in $lastError (null means "no credentials
 * presented", not an error); server {error} refusals also set
 * $serverError to the raw code. Verified identity is held in
 * $userTokens, or $bearerClaims for a program. Getting tokens as a
 * program is ZanAuthMachineClient's. ZanJwt owns discovery and JWT
 * crypto.
 */
final class ZanAuthClient
{
    /** How a static key starts, whichever fleet issued it, and its kind (see ZanAuth's credential format). */
    private const string STATIC_KEY_PREFIX = 'zanauth_';
    private const string STATIC_KEY_KIND = '_static_key_';

    /** Requested login scopes when the application provides none. */
    private const string DEFAULT_SCOPE = 'openid profile email';

    /**
     * Our own login-challenge window: how long a person may take between
     * being sent to ZanAuth and coming back, so it must be at least as long
     * as ZanAuth's longest sign-in: two hours, and the five minutes ZanAuth
     * keeps an ended one, so the person who comes back late still reaches
     * the page that says what happened. The code the person comes back with
     * lives only a minute, which is unrelated.
     */
    private const int CALLBACK_SECONDS = 7500;

    private TokenStore $tokenStore;

    /** Made at the first post, then kept, so the posts share a connection. */
    private ?FormPost $formPost = null;

    /** @var list<Algo>|null What $signInAlgos answered, asked at the first check of a person's tokens. */
    private ?array $signInAlgosAccepted = null;

    /** @var list<Algo|AlgoPair>|null What $bearerAlgos answered, asked at the first check of a bearer token. */
    private ?array $bearerAlgosAccepted = null;

    private(set) ?UserTokens $userTokens = null;

    /**
     * The refresh token this request presented and the issuer replaced
     * with a new one, which $userTokens now holds and this request's
     * answer gives the token store; null while none was replaced. The
     * browser holds the new one only once that answer reaches it, and the
     * issuer takes the replaced one for a short grace only: presented
     * after it, it counts as a stolen copy and ends the session. So an
     * application whose answer can come late, or never, sends the new
     * tokens first and is asked again. A refresh inside the grace, which
     * gets no new refresh token, leaves it null; a program's bearer
     * credential never sets it.
     *
     * @internal
     */
    private(set) ?string $replacedRefreshToken = null;

    /**
     * What a program's bearer credential said, verified for this app: an
     * access token's claims, or a static key's as introspection answered
     * them (authenticateBearer()).
     */
    private(set) ?AccessTokenClaims $bearerClaims = null;

    /**
     * The keys this request's verified tokens were signed with, their
     * `kid`s: a bearer access token's, or a session's ID and access
     * tokens'. A static key has none.
     *
     * @var list<string>
     *
     * @internal
     */
    private(set) array $verifiedKeyIds = [];
    private(set) ?string $lastError = null;
    /**
     * Raw RFC 6749 error code when the server itself refused with an
     * {error} object (invalid_grant, invalid_client, ...). Null when the
     * last failure was anything else. The client clears the stored tokens
     * only on invalid_grant; every other failure leaves them for retry.
     */
    private(set) ?string $serverError = null;

    /**
     * @param string|null $clientSecret Null for an app that has none: it
     *     signs in with PKCE alone and names itself by `client_id` in each
     *     post. Such an app cannot have a static key checked.
     * @param string|null $clientIp The IP address of the being this request
     *     is for, which the issuer checks a static key, a sign-in and a
     *     refresh against: sent as `za_client_ip`, since the issuer sees
     *     this server's address, not the being's. Null when there is none
     *     to give. One that is no IP address is refused before anything is
     *     sent. The issuer takes it only from an app that sends its secret.
     * @param Closure(): list<Algo> $signInAlgos The algorithms the
     *     sign-in app's tokens, a person's ID token and access token, are
     *     taken in: those its issuer signs with now (one, or two while it
     *     changes from one to another), so a token signed with another
     *     key of the issuer's set is refused. Asked once, when a token is first checked, so a
     *     request that checks none pays nothing for it. None means they
     *     cannot be had now: no token is taken, and the refresh token is
     *     neither used nor forgotten (refreshUser()).
     * @param Closure(): list<Algo|AlgoPair> $bearerAlgos The same for the
     *     app whose audience a program's bearer token names
     *     (`$accessAudience`), with a pair of signatures where the site
     *     takes one.
     */
    public function __construct(
        private ZanJwt $jwt,
        private string $issuer,
        private string $clientId,
        #[SensitiveParameter] private ?string $clientSecret,
        private string $callbackUrl,
        private string $accountCallbackUrl,
        private string|array $accessAudience,
        private ?string $clientIp,
        private Closure $signInAlgos,
        private Closure $bearerAlgos,
        TokenStore $tokenStore,
        private int $httpTimeoutSec = 10,
        /** Whether the addresses it reaches (the issuer, the endpoint) must be public: true unless you pass false, for an issuer or endpoint of your own at an internal address. */ private bool $publicAddressesOnly = true,
    ) {
        $this->tokenStore = $tokenStore;
    }

    /**
     * Who is signed in, however: a person's access token from the token
     * store, or a program's bearer credential, whichever this request's
     * check verified. Null when neither did.
     */
    public function signedInClaims(): ?AccessTokenClaims
    {
        return $this->userTokens->access ?? $this->bearerClaims;
    }

    /**
     * Start a login: remember the challenge, then redirect the
     * browser to the returned URL. Null scope requests the default
     * set; null prompt omits the param. `returnTo` and `cancelTo` ride
     * with the challenge and come back from handleCallback() as they
     * were given, `returnTo` after a login and `cancelTo` after one the
     * person canceled; what they mean is the caller's. `inviteKey`
     * signs up with an invite the issuer sent (`za_invite_key`,
     * ZanAuth's own). `uiLocales` names the languages the issuer's pages
     * are asked to be drawn in, by preference (OpenID Connect's
     * `ui_locales`, BCP 47 tags with spaces between); null omits it.
     * `loginHint` is the username the person is expected to sign in with
     * (`login_hint`). `resource` asks for an access token for that API
     * (RFC 8707), which `accessAudience` then has to name.
     */
    public function beginLogin(
        ?string $scope = null,
        ?string $prompt = null,
        #[SensitiveParameter] ?string $inviteKey = null,
        string $returnTo = '',
        string $cancelTo = '',
        ?string $uiLocales = null,
        #[SensitiveParameter] ?string $loginHint = null,
        ?string $resource = null,
    ): ?string {
        $this->lastError = null;
        $this->serverError = null;
        $doc = $this->discovery();
        if ($doc === null) {
            return null;
        }
        if (
            !is_string(value: $doc->authorization_endpoint)
            || $doc->authorization_endpoint === ''
        ) {
            return $this->failNull(
                message: 'Discovery has no authorization_endpoint',
            );
        }

        $state = self::freshNonce();
        $codeVerifier = self::freshNonce();
        $nonce = self::freshNonce();
        if ($scope === null || $scope === '') {
            $scope = self::DEFAULT_SCOPE;
        }

        $params = [
            'response_type' => 'code',
            'client_id' => $this->clientId,
            'redirect_uri' => $this->callbackUrl,
            'scope' => $scope,
            'state' => $state,
            'code_challenge' =>
                CodeChallengeMethod::S256->challenge(
                    verifier: $codeVerifier,
                ),
            'code_challenge_method' => CodeChallengeMethod::S256->value,
            'nonce' => $nonce,
        ];
        if ($prompt !== null && $prompt !== '') {
            $params['prompt'] = $prompt;
        }
        if ($inviteKey !== null && $inviteKey !== '') {
            $params['za_invite_key'] = $inviteKey;
        }
        if ($uiLocales !== null && $uiLocales !== '') {
            $params['ui_locales'] = $uiLocales;
        }
        if ($loginHint !== null && $loginHint !== '') {
            $params['login_hint'] = $loginHint;
        }
        if ($resource !== null && $resource !== '') {
            $params['resource'] = $resource;
        }

        $callback =
            $state
            . '.'
            . $codeVerifier
            . '.'
            . $nonce
            . '.'
            . ZanUtils::base64UrlEncode(data: $returnTo)
            . '.'
            . ZanUtils::base64UrlEncode(data: $cancelTo);
        $this->tokenStore->change(keep: [
            new TokenStoreItem(
                entry: TokenStoreEntry::CALLBACK,
                value: $callback,
                expiresAt: time() + self::CALLBACK_SECONDS,
            ),
        ]);
        return self::buildUrl(
            base: $doc->authorization_endpoint,
            params: $params,
        );
    }

    /**
     * Start a login the issuer asked for: a request to the app's
     * `initiate_login_uri` with `iss` and `login_hint` (OpenID Connect
     * Core §4), as ZanAuth sends one. `clientFor` gives the client for an
     * issuer, or null for one the app does not know; it is asked with the
     * trailing slash as it came and then the other way. An invite link leads
     * here too and carries `za_invite_key`: `inviteKey` takes it, null when
     * the request has none, or the invited person cannot sign up. The rest
     * is as in
     * beginLogin(). Null, with nothing sent, when no client of that issuer
     * is known; null too when the client's beginLogin() fails, and its
     * lastError says why.
     *
     * @param Closure(string): ?self $clientFor
     */
    public static function beginLoginFromIssuer(
        ?string $iss,
        #[SensitiveParameter] ?string $loginHint,
        #[SensitiveParameter] ?string $inviteKey,
        Closure $clientFor,
        string $returnTo = '',
        string $cancelTo = '',
        ?string $scope = null,
        ?string $prompt = null,
        ?string $uiLocales = null,
        ?string $resource = null,
    ): ?string {
        if ($iss === null || $iss === '') {
            return null;
        }
        $client = $clientFor($iss)
            ?? $clientFor(
                str_ends_with(haystack: $iss, needle: '/') ? rtrim(string: $iss, characters: '/') : "{$iss}/",
            );
        if ($client === null || !$client->isIssuer(iss: $iss)) {
            return null;
        }
        return $client->beginLogin(
            scope: $scope,
            prompt: $prompt,
            inviteKey: $inviteKey,
            returnTo: $returnTo,
            cancelTo: $cancelTo,
            uiLocales: $uiLocales,
            loginHint: $loginHint,
            resource: $resource,
        );
    }

    /**
     * Whether `iss` names this client's issuer: what a sign-in another
     * party started (initiate_login_uri) is checked by before it is
     * followed.
     */
    public function isIssuer(string $iss): bool
    {
        return (
            rtrim(string: $iss, characters: '/') === rtrim(
                string: $this->issuer,
                characters: '/',
            )
        );
    }

    /**
     * The person's account page at the issuer, for a browser to go to:
     * it offers a way back to `accountCallbackUrl`, which the issuer
     * checks against this app's redirect URIs, with `returnTo` as the
     * state it hands back, and `uiLocales` the languages its page is
     * asked to be drawn in, as beginLogin() takes them. `chooseLanguage`,
     * a BCP 47 tag, opens the page ready to make that language the
     * person's (`za_language`, ZanAuth's own); they save it there. Null
     * when discovery fails.
     */
    public function accountUrl(
        string $returnTo,
        ?string $uiLocales = null,
        ?string $chooseLanguage = null,
    ): ?string {
        $this->lastError = null;
        $this->serverError = null;
        $doc = $this->discovery();
        if ($doc === null) {
            return null;
        }
        if (
            !is_string(value: $doc->za_account_endpoint)
            || $doc->za_account_endpoint === ''
        ) {
            return $this->failNull(
                message: 'Discovery has no za_account_endpoint',
            );
        }
        return self::buildUrl(
            base: $doc->za_account_endpoint,
            params: [
                'client_id' => $this->clientId,
                'redirect_uri' => $this->accountCallbackUrl,
                'state' => $returnTo,
                ...(
                    $uiLocales === null || $uiLocales === ''
                        ? []
                        : ['ui_locales' => $uiLocales]
                ),
                ...(
                    $chooseLanguage === null || $chooseLanguage === ''
                        ? []
                        : ['za_language' => $chooseLanguage]
                ),
            ],
        );
    }

    /**
     * The languages the issuer draws its pages in, as BCP 47 tags (its
     * discovery document's `ui_locales_supported`); empty when it does
     * not say or discovery fails.
     *
     * @return list<string>
     */
    public function uiLocalesSupported(): array
    {
        return $this->discovery()->ui_locales_supported ?? [];
    }

    /**
     * Refresh the held tokens now, though they have not expired: after
     * something changed what they carry, such as the person's roles.
     * Holds and mirrors the new tokens on true.
     *
     * @throws InvalidUriException
     */
    public function refreshNow(): bool
    {
        $refreshToken = $this->tokenStore->get(
            entry: TokenStoreEntry::REFRESH_TOKEN,
        );
        if ($refreshToken === null) {
            return false;
        }
        $tokens = $this->refreshUser(refreshToken: $refreshToken);
        if ($tokens === null) {
            if ($this->serverError === 'invalid_grant') {
                $this->clearTokens();
            }
            return false;
        }
        $this->mirrorTokens(tokens: $tokens);
        return true;
    }

    /**
     * Finish a login from the callback query. Success holds the user
     * tokens, mirrors them, and gives back the `returnTo` the login
     * began with. A login the person canceled (`access_denied`, its
     * state this browser's) gives back the `cancelTo` it began with and
     * holds nothing, its reason in lastError.
     * Any other failure is null, holds nothing and touches no stored
     * entry, so it cannot clobber a newer login's challenge that is still in
     * flight.
     *
     * @throws InvalidUriException
     */
    public function handleCallback(
        #[SensitiveParameter] ?string $code,
        #[SensitiveParameter] ?string $state,
        ?string $error,
        ?string $errorDescription,
    ): ?string {
        $this->lastError = null;
        $this->serverError = null;
        $this->userTokens = null;
        $this->bearerClaims = null;
        $this->verifiedKeyIds = [];
        if ($state === null || $state === '') {
            return $this->failNull(message: 'Callback state is missing');
        }
        $callback = $this->tokenStore->get(entry: TokenStoreEntry::CALLBACK);
        if ($callback === null) {
            return $this->failNull(message: 'Callback record is missing');
        }
        $parts = explode(separator: '.', string: $callback);
        if (
            count(value: $parts) !== 5
            || $parts[0] === ''
            || $parts[1] === ''
            || $parts[2] === ''
        ) {
            return $this->failNull(message: 'Callback record is malformed');
        }
        if (!hash_equals(known_string: $parts[0], user_string: $state)) {
            return $this->failNull(message: 'Callback state check failed');
        }
        if ($error !== null && $error !== '') {
            $denied =
                $errorDescription !== null && $errorDescription !== ''
                    ? $errorDescription
                    : $error;
            // The person canceled (or may not sign in): on to cancelTo, signed out as before.
            if ($error === 'access_denied') {
                $cancelTo = ZanUtils::base64UrlDecode(data: $parts[4]);
                if ($cancelTo === null) {
                    return $this->failNull(
                        message: 'Callback record is malformed',
                    );
                }
                $this->lastError = $denied;
                $this->tokenStore->change(
                    forget: [TokenStoreEntry::CALLBACK],
                );
                return $cancelTo;
            }
            return $this->failNull(message: $denied);
        }
        if ($code === null || $code === '') {
            return $this->failNull(message: 'Callback code is missing');
        }

        $package = $this->postToken(fields: [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $this->callbackUrl,
            'code_verifier' => $parts[1],
        ]);
        if ($package === null) {
            return null;
        }
        $tokens = $this->holdUserPackage(
            package: $package,
            presentedRefresh: null,
            expectedNonce: $parts[2],
        );
        if ($tokens === null) {
            return null;
        }
        $returnTo = ZanUtils::base64UrlDecode(data: $parts[3]);
        if ($returnTo === null) {
            return $this->failNull(message: 'Callback record is malformed');
        }
        $this->mirrorTokens(tokens: $tokens, newSignIn: true);
        return $returnTo;
    }

    /**
     * Verify presented JWTs, refreshing through the refresh token when
     * they are missing or expired. Holds the tokens on true.
     */
    private function authenticate(
        #[SensitiveParameter] ?string $idJwt,
        #[SensitiveParameter] ?string $accessJwt,
        #[SensitiveParameter] ?string $refreshToken,
    ): ?UserTokens {
        $this->lastError = null;
        $this->serverError = null;
        $this->userTokens = null;
        if ($refreshToken === null || $refreshToken === '') {
            return null;
        }
        $pairPresented =
            $idJwt !== null
            && $idJwt !== ''
            && $accessJwt !== null
            && $accessJwt !== '';
        if ($pairPresented) {
            $pair = $this->verifyUserPair(idJwt: $idJwt, accessJwt: $accessJwt);
            if ($pair !== null) {
                return $this->userTokens = new UserTokens(
                    id: $pair[0],
                    access: $pair[1],
                    idJwt: $idJwt,
                    accessJwt: $accessJwt,
                    refreshToken: $refreshToken,
                    idExpiresAt: $pair[0]->exp,
                    accessExpiresAt: $pair[1]->exp,
                    sessionExp: null,
                );
            }
        }
        return $this->refreshUser(refreshToken: $refreshToken);
    }

    /**
     * Exchange a refresh token for new tokens, holding them on true. Not
     * while the sign-in app's algorithms cannot be had ($signInAlgos
     * answered none): the issuer would rotate the refresh token, the new
     * tokens would fail here as the stored ones did, the new refresh token
     * would never be stored, and the next refresh, with the old one, would
     * end the session as a replay. The stored tokens are kept, and the
     * next request checks them again.
     */
    private function refreshUser(#[SensitiveParameter] string $refreshToken): ?UserTokens
    {
        $this->lastError = null;
        $this->serverError = null;
        $this->userTokens = null;
        if ($refreshToken === '') {
            return null;
        }
        if ($this->acceptedSignInAlgos() === []) {
            return $this->failNull(
                message: 'The algorithms this app\'s tokens are signed with could not be read, so they cannot be checked now; the stored tokens are kept and not refreshed',
            );
        }
        $package = $this->postToken(fields: [
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
        ]);
        if ($package === null) {
            return null;
        }
        $tokens = $this->holdUserPackage(
            package: $package,
            presentedRefresh: $refreshToken,
            expectedNonce: null,
        );
        // A new refresh token comes with the session's end (holdUserPackage()): inside the grace, the one that replaced this one, given again.
        if ($tokens?->sessionExp !== null) {
            $this->replacedRefreshToken = $refreshToken;
        }
        return $tokens;
    }

    /**
     * Whether the token store holds a user session to check at all:
     * the refresh token, without which nothing verifies. Reads only
     * the store, so it answers "nobody signed in" for free.
     */
    public function hasStoredSession(): bool
    {
        return (
            $this->tokenStore->get(
                entry: TokenStoreEntry::REFRESH_TOKEN,
            ) !== null
        );
    }

    /**
     * Check the user's tokens: verify the held JWTs, refreshing
     * through the refresh token when they are missing or expired.
     * Holds the tokens on true.
     *
     * @throws InvalidUriException
     */
    public function authenticateUser(): bool
    {
        $this->bearerClaims = null;
        $this->verifiedKeyIds = [];
        $storedIdJwt = $this->tokenStore->get(entry: TokenStoreEntry::ID_TOKEN);
        $storedAccessJwt = $this->tokenStore->get(
            entry: TokenStoreEntry::ACCESS_TOKEN,
        );
        $storedRefreshToken = $this->tokenStore->get(
            entry: TokenStoreEntry::REFRESH_TOKEN,
        );
        // authenticate() clears the last error and the held tokens itself.
        $tokens = $this->authenticate(
            idJwt: $storedIdJwt,
            accessJwt: $storedAccessJwt,
            refreshToken: $storedRefreshToken,
        );
        if ($tokens === null) {
            if ($this->serverError === 'invalid_grant') {
                $this->clearTokens();
            }
            return false;
        }
        // Tokens that verified as stored are already in the store: writing
        // them again would send the same cookies on every request. Only a
        // refresh gives new ones to keep.
        if (
            $tokens->idJwt !== $storedIdJwt
            || $tokens->accessJwt !== $storedAccessJwt
            || $tokens->refreshToken !== $storedRefreshToken
        ) {
            $this->mirrorTokens(tokens: $tokens);
        }
        return true;
    }

    /**
     * Verify and store tokens minted directly by ZanAuth for this site (such
     * as a throwaway demo sandbox sign-in), writing them to the token store.
     *
     * @internal
     */
    public function adoptTokens(
        #[SensitiveParameter] string $idJwt,
        #[SensitiveParameter] string $accessJwt,
        #[SensitiveParameter] string $refreshToken,
        int $sessionExp,
    ): bool {
        $this->lastError = null;
        $this->serverError = null;
        $this->userTokens = null;
        $this->bearerClaims = null;
        $this->verifiedKeyIds = [];
        $pair = $this->verifyUserPair(idJwt: $idJwt, accessJwt: $accessJwt);
        if ($pair === null) {
            return false;
        }
        $tokens = new UserTokens(
            id: $pair[0],
            access: $pair[1],
            idJwt: $idJwt,
            accessJwt: $accessJwt,
            refreshToken: $refreshToken,
            idExpiresAt: $pair[0]->exp,
            accessExpiresAt: $pair[1]->exp,
            sessionExp: $sessionExp,
        );
        $this->userTokens = $tokens;
        $this->mirrorTokens(tokens: $tokens, newSignIn: true);
        return true;
    }

    /** Clear held user tokens and cookies locally without redirecting through IdP logout. */
    public function clearLocalSession(): void
    {
        $this->lastError = null;
        $this->serverError = null;
        $this->userTokens = null;
        $this->bearerClaims = null;
        $this->verifiedKeyIds = [];
        $this->clearTokens();
    }

    /**
     * A program's bearer credential, from the Authorization header,
     * checked for this app as the API it calls: an access token this
     * app's issuer minted for it, verified here against the issuer's key
     * set; or a static key (`zanauth_<environment>_static_key_…`), which
     * the issuer is asked about (introspection, RFC 7662) with this app's
     * own credential and the address the key came from. Holds the claims
     * on true; no header is false with no error.
     *
     * @throws InvalidUriException
     */
    public function authenticateBearer(#[SensitiveParameter] ?string $authorization): bool
    {
        $this->lastError = null;
        $this->serverError = null;
        $this->userTokens = null;
        $this->bearerClaims = null;
        $this->verifiedKeyIds = [];
        $prefix = 'Bearer ';
        if (
            $authorization === null
            || !str_starts_with(
                haystack: $authorization,
                needle: $prefix,
            )
        ) {
            return false;
        }
        $credential = substr(string: $authorization, offset: strlen(string: $prefix));
        if (
            str_starts_with(
                haystack: $credential,
                needle: self::STATIC_KEY_PREFIX,
            )
            && str_contains(
                haystack: $credential,
                needle: self::STATIC_KEY_KIND,
            )
        ) {
            return $this->introspectStaticKey(key: $credential);
        }
        $result = $this->jwt->verifyToken(
            token: $credential,
            expectedIssuer: $this->issuer,
            expectedAudience: $this->accessAudience,
            acceptedAlgos: $this->bearerAlgosAccepted ??= ($this->bearerAlgos)(),
            publicAddressesOnly: $this->publicAddressesOnly,
        );
        if ($result->isFailed() || !is_array(value: $result->payload)) {
            return $this->failFalse(
                message: "Access token rejected: {$result->errorMessage}",
            );
        }
        $this->rememberKeyId(header: $result->header);
        $this->bearerClaims = new AccessTokenClaims(claims: $result->payload);
        return true;
    }

    /**
     * Let go of the bearer credential authenticateBearer() holds, for a
     * caller that verified it and still refuses it, so signedInClaims()
     * no longer names its being.
     *
     * @internal
     */
    public function forgetBearer(): void
    {
        $this->bearerClaims = null;
        $this->verifiedKeyIds = [];
    }

    /** A static key, as the issuer's introspection endpoint answers for this app. */
    private function introspectStaticKey(#[SensitiveParameter] string $key): bool
    {
        if ($this->clientSecret === null) {
            return $this->failFalse(
                message: 'A static key can only be checked by an app with a client secret',
            );
        }
        $doc = $this->discovery();
        if ($doc === null) {
            return false;
        }
        if (
            !is_string(value: $doc->introspection_endpoint)
            || $doc->introspection_endpoint === ''
        ) {
            return $this->failFalse(
                message: 'Discovery has no introspection_endpoint',
            );
        }
        $answer = $this->postForm(
            url: $doc->introspection_endpoint,
            fields: ['token' => $key],
        );
        if ($answer === null) {
            return false;
        }
        if (($answer['active'] ?? false) !== true) {
            return $this->failFalse(
                message: 'Static key is not active for this app',
            );
        }
        $now = time();
        $claims = [
            'iss' => $answer['iss'] ?? '',
            'sub' => $answer['sub'] ?? '',
            'aud' => $answer['aud'] ?? '',
            'client_id' => $answer['client_id'] ?? null,
            'scope' => $answer['scope'] ?? null,
            'iat' => $now,
            'exp' => $now,
            'roles' => $answer['roles'] ?? [],
            'entitlements' => $answer['entitlements'] ?? [],
        ];
        foreach ($answer['za_target_roles'] ?? [] as $targetUri => $roles) {
            $claims[AccessTokenClaims::TARGET_ROLES_CLAIM_PREFIX . $targetUri] = $roles;
        }
        foreach ($answer['za_role_permissions'] ?? [] as $role => $permissions) {
            $claims[AccessTokenClaims::ROLE_PERMISSIONS_CLAIM_PREFIX . $role] = $permissions;
        }
        // A being past the targets a token lists: the nearest listed target above them, and the target types beneath it.
        foreach ($answer['za_held_beneath'] ?? [] as $targetUri => $targetTypeCodes) {
            $claims[AccessTokenClaims::HELD_BENEATH_CLAIM_PREFIX . $targetUri] = $targetTypeCodes;
        }
        foreach ($answer['za_target_plans'] ?? [] as $targetUri => $plans) {
            $claims[AccessTokenClaims::TARGET_PLANS_CLAIM_PREFIX . $targetUri] = $plans;
        }
        $claims[AccessTokenClaims::DEMO_CLAIM] =
            ($answer['za_demo'] ?? null)
            === true;
        $this->bearerClaims = new AccessTokenClaims(claims: $claims);
        return true;
    }

    /**
     * End the session: the stored tokens always clear, and the
     * returned URL takes the browser through IdP logout (null
     * falls back local). The IdP hands `state` back to
     * `postLogoutRedirectUri`; what it means is the caller's.
     */
    public function logout(
        string $postLogoutRedirectUri,
        string $state,
    ): ?string {
        $this->lastError = null;
        $this->serverError = null;
        $this->userTokens = null;
        $this->bearerClaims = null;
        $this->verifiedKeyIds = [];
        // Read before the tokens clear: a server-side store forgets at once.
        $hint = $this->tokenStore->get(entry: TokenStoreEntry::ID_TOKEN);
        $this->clearTokens();
        $doc = $this->discovery();
        if ($doc === null) {
            return null;
        }
        if (
            !is_string(value: $doc->end_session_endpoint)
            || $doc->end_session_endpoint === ''
        ) {
            $this->lastError = 'Discovery has no end_session_endpoint';
            return null;
        }
        // The client id goes too: a hint that has expired, or whose key is gone, still names the app by it.
        $params = [
            'state' => $state,
            'post_logout_redirect_uri' => $postLogoutRedirectUri,
            'client_id' => $this->clientId,
        ];
        if ($hint !== null) {
            $params['id_token_hint'] = $hint;
        }
        return self::buildUrl(
            base: $doc->end_session_endpoint,
            params: $params,
        );
    }

    /**
     * @return array<string, mixed>|null
     * @throws InvalidUriException
     */
    private function verify(
        #[SensitiveParameter] string $token,
        string|array $audience,
        string $label,
    ): ?array {
        $result = $this->jwt->verifyToken(
            token: $token,
            expectedIssuer: $this->issuer,
            expectedAudience: $audience,
            acceptedAlgos: $this->acceptedSignInAlgos(),
            publicAddressesOnly: $this->publicAddressesOnly,
        );
        if ($result->isFailed()) {
            return $this->failNull(
                message: "$label rejected: {$result->errorMessage}",
            );
        }
        if (!is_array(value: $result->payload)) {
            return $this->failNull(
                message: "$label verified but payload is missing",
            );
        }
        $this->rememberKeyId(header: $result->header);
        return $result->payload;
    }

    /**
     * What $signInAlgos answers, asked once per request.
     *
     * @return list<Algo>
     */
    private function acceptedSignInAlgos(): array
    {
        return $this->signInAlgosAccepted ??= ($this->signInAlgos)();
    }

    /** @param array<string, mixed>|null $header A verified token's header. */
    private function rememberKeyId(?array $header): void
    {
        $keyId = $header['kid'] ?? null;
        if (is_string(value: $keyId)) {
            $this->verifiedKeyIds[] = $keyId;
        }
    }

    /**
     * @return array{0: IdTokenClaims, 1: AccessTokenClaims}|null
     * @throws InvalidUriException
     */
    private function verifyUserPair(
        #[SensitiveParameter] string $idJwt,
        #[SensitiveParameter] string $accessJwt,
    ): ?array {
        $idPayload = $this->verify(
            token: $idJwt,
            audience: $this->clientId,
            label: 'ID token',
        );
        if ($idPayload === null) {
            return null;
        }
        $accessPayload = $this->verify(
            token: $accessJwt,
            audience: $this->accessAudience,
            label: 'Access token',
        );
        if ($accessPayload === null) {
            return null;
        }
        return [
            new IdTokenClaims(claims: $idPayload),
            new AccessTokenClaims(claims: $accessPayload),
        ];
    }

    /**
     * Verify an exchanged token package and hold it. Each JWT cookie
     * follows its own token's exp. The refresh cookie is set only when the
     * response carries a refresh token: a new one, or inside the grace the
     * current one again. Without one the caller's cookie stays untouched.
     *
     * @param array<string, mixed> $package
     *
     * @throws InvalidUriException
     */
    private function holdUserPackage(
        #[SensitiveParameter] array $package,
        #[SensitiveParameter] ?string $presentedRefresh,
        ?string $expectedNonce,
    ): ?UserTokens {
        $this->userTokens = null;
        $idJwt = $package['id_token'] ?? null;
        $accessJwt = $package['access_token'] ?? null;
        $refreshRaw = $package['refresh_token'] ?? null;
        $sessionExp = $package['za_session_exp'] ?? null;
        $complete =
            is_string(value: $idJwt)
            && $idJwt !== ''
            && is_string(value: $accessJwt)
            && $accessJwt !== ''
            && is_int(value: $sessionExp);
        if (!$complete) {
            return $this->failNull(
                message: 'Token response is missing id_token, access_token, or za_session_exp',
            );
        }
        $pair = $this->verifyUserPair(idJwt: $idJwt, accessJwt: $accessJwt);
        if ($pair === null) {
            return null;
        }
        if (
            $expectedNonce !== null
            && !hash_equals(
                known_string: $expectedNonce,
                user_string: $pair[0]->nonce,
            )
        ) {
            return $this->failNull(
                message: 'ID token nonce does not match login request',
            );
        }
        if ($refreshRaw === null) {
            if ($presentedRefresh === null) {
                return $this->failNull(
                    message: 'Token response omitted refresh_token with no refresh context',
                );
            }
            $refresh = $presentedRefresh;
            $refreshExp = null;
        } else {
            if (!is_string(value: $refreshRaw) || $refreshRaw === '') {
                return $this->failNull(
                    message: 'Token response has a malformed refresh_token',
                );
            }
            $refresh = $refreshRaw;
            $refreshExp = $sessionExp;
        }
        return $this->userTokens = new UserTokens(
            id: $pair[0],
            access: $pair[1],
            idJwt: $idJwt,
            accessJwt: $accessJwt,
            refreshToken: $refresh,
            idExpiresAt: $pair[0]->exp,
            accessExpiresAt: $pair[1]->exp,
            sessionExp: $refreshExp,
        );
    }

    /**
     * Keep held user tokens in the token store, in one write. A finished
     * sign-in (`newSignIn`) also forgets its callback record.
     */
    private function mirrorTokens(
        UserTokens $tokens,
        bool $newSignIn = false,
    ): void {
        $keep = [
            new TokenStoreItem(
                entry: TokenStoreEntry::ID_TOKEN,
                value: $tokens->idJwt,
                expiresAt: $tokens->idExpiresAt,
            ),
            new TokenStoreItem(
                entry: TokenStoreEntry::ACCESS_TOKEN,
                value: $tokens->accessJwt,
                expiresAt: $tokens->accessExpiresAt,
            ),
        ];
        if ($tokens->sessionExp !== null) {
            $keep[] = new TokenStoreItem(
                entry: TokenStoreEntry::REFRESH_TOKEN,
                value: $tokens->refreshToken,
                expiresAt: $tokens->sessionExp,
            );
        }
        $this->tokenStore->change(
            keep: $keep,
            forget: $newSignIn ? [TokenStoreEntry::CALLBACK] : [],
            newSignIn: $newSignIn,
        );
    }

    private function clearTokens(): void
    {
        $this->tokenStore->change(forget: [
            TokenStoreEntry::ID_TOKEN,
            TokenStoreEntry::ACCESS_TOKEN,
            TokenStoreEntry::REFRESH_TOKEN,
        ]);
    }

    private function discovery(): ?OpenIdConfiguration
    {
        $doc = $this->jwt->getOpenIdConfiguration(
            issuer: $this->issuer,
            publicAddressesOnly: $this->publicAddressesOnly,
        );
        if ($doc === null) {
            $this->lastError = 'Discovery failed for issuer.';
        }
        return $doc;
    }

    /**
     * @param array<string, string> $fields
     *
     * @return array<string, mixed>|null
     */
    private function postToken(#[SensitiveParameter] array $fields): ?array
    {
        $doc = $this->discovery();
        if ($doc === null) {
            return null;
        }
        if (
            !is_string(value: $doc->token_endpoint)
            || $doc->token_endpoint === ''
        ) {
            return $this->failNull(message: 'Discovery has no token_endpoint');
        }
        return $this->postForm(url: $doc->token_endpoint, fields: $fields);
    }

    /**
     * Form POST as this app: Basic client auth with its secret, else its
     * `client_id` among the fields; and the being's address when there is
     * one. Server {error} bodies fail even on HTTP 200, which is ZanAuth's
     * default error status.
     *
     * @param array<string, string> $fields
     *
     * @return array<string, mixed>|null
     */
    private function postForm(string $url, #[SensitiveParameter] array $fields): ?array
    {
        if ($this->clientIp !== null) {
            if (filter_var(value: $this->clientIp, filter: FILTER_VALIDATE_IP) === false) {
                $this->serverError = null;
                return $this->failNull(message: 'clientIp is not an IP address');
            }
            $fields['za_client_ip'] = $this->clientIp;
        }
        if ($this->clientSecret === null) {
            $fields['client_id'] = $this->clientId;
        }
        $this->formPost ??= new FormPost(publicAddressesOnly: $this->publicAddressesOnly);
        $answer = $this->formPost->send(
            url: $url,
            fields: $fields,
            basicUser: $this->clientSecret === null ? null : $this->clientId,
            basicPassword: $this->clientSecret,
            timeoutSeconds: $this->httpTimeoutSec,
        );
        $this->serverError = $answer->serverError;
        if ($answer->data === null) {
            return $this->failNull(message: $answer->error ?? 'Request failed');
        }
        return $answer->data;
    }

    private static function freshNonce(): string
    {
        return ZanUtils::base64UrlEncode(data: random_bytes(length: 32));
    }

    /**
     * @param array<string, string> $params
     */
    private static function buildUrl(string $base, #[SensitiveParameter] array $params): string
    {
        $query = http_build_query(
            data: $params,
            numeric_prefix: '',
            arg_separator: '&',
            encoding_type: PHP_QUERY_RFC3986,
        );
        $separator = str_contains(haystack: $base, needle: '?') ? '&' : '?';
        return $base . $separator . $query;
    }

    private function failNull(string $message): null
    {
        $this->lastError = $message;
        return null;
    }

    private function failFalse(string $message): false
    {
        $this->lastError = $message;
        return false;
    }

    /** What var_dump() and print_r() show: never the client secret, a token or the token store. */
    public function __debugInfo(): array
    {
        return [
            'issuer' => $this->issuer,
            'clientId' => $this->clientId,
            'callbackUrl' => $this->callbackUrl,
            'accountCallbackUrl' => $this->accountCallbackUrl,
            'accessAudience' => $this->accessAudience,
            'clientIp' => $this->clientIp,
            'userTokens' => $this->userTokens,
            'bearerClaims' => $this->bearerClaims,
            'verifiedKeyIds' => $this->verifiedKeyIds,
            'lastError' => $this->lastError,
            'serverError' => $this->serverError,
            'httpTimeoutSec' => $this->httpTimeoutSec,
            'publicAddressesOnly' => $this->publicAddressesOnly,
        ];
    }
}
