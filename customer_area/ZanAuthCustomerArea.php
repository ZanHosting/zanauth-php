<?php

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area;

use SensitiveParameter;
use UnexpectedValueException;
use ZanHosting\ZanAuth\_enum\M2mCredentialKind;
use ZanHosting\ZanAuth\customer_area\_dto\BeingDetails;
use ZanHosting\ZanAuth\customer_area\_dto\BeingEntry;
use ZanHosting\ZanAuth\customer_area\_dto\BoughtCoverage;
use ZanHosting\ZanAuth\customer_area\_dto\BoughtSubscription;
use ZanHosting\ZanAuth\customer_area\_dto\CredentialLine;
use ZanHosting\ZanAuth\customer_area\_dto\CredentialPage;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_dto\NamedTargetSummary;
use ZanHosting\ZanAuth\customer_area\_dto\NewCredential;
use ZanHosting\ZanAuth\customer_area\_dto\NewMachine;
use ZanHosting\ZanAuth\customer_area\_dto\PlanOnSale;
use ZanHosting\ZanAuth\customer_area\_dto\RoleInviteMade;
use ZanHosting\ZanAuth\customer_area\_dto\RolesWithinRemoved;
use ZanHosting\ZanAuth\customer_area\_dto\TargetBillingSummary;
use ZanHosting\ZanAuth\customer_area\_dto\TargetCoverage;
use ZanHosting\ZanAuth\customer_area\_dto\TargetDetails;
use ZanHosting\ZanAuth\customer_area\_dto\TargetHolder;
use ZanHosting\ZanAuth\customer_area\_dto\TargetLine;
use ZanHosting\ZanAuth\customer_area\_dto\TargetMemberRolesSaved;
use ZanHosting\ZanAuth\customer_area\_dto\TargetName;
use ZanHosting\ZanAuth\customer_area\_dto\TargetPage;
use ZanHosting\ZanAuth\customer_area\_dto\TargetRoleInvite;
use ZanHosting\ZanAuth\customer_area\_dto\TargetRoleInvitesWithin;
use ZanHosting\ZanAuth\customer_area\_dto\TargetRoles;
use ZanHosting\ZanAuth\customer_area\_dto\TargetsWithin;
use ZanHosting\ZanAuth\customer_area\_dto\TargetType;
use ZanHosting\ZanAuth\customer_area\_dto\TargetTypeDeclaration;
use ZanHosting\ZanAuth\customer_area\_enum\SubscriptionState;
use ZanHosting\ZanAuth\customer_area\_enum\ThemeImage;
use ZanHosting\ZanAuth\customer_area\_enum\UsernameEmailRule;
use ZanHosting\ZanCurl\_enum\CurlRequestType;
use ZanHosting\ZanCurl\_interface\AccessTokenSource;
use function array_chunk;
use function array_flip;
use function array_map;
use function array_unique;
use function array_values;
use function base64_encode;
use function is_array;
use function is_int;
use function is_string;
use function strtolower;

/**
 * ZanAuth's customer-area API for one solar system, as any customer's
 * program calls it: a bearer token for ZanAuth's own solar system, from a
 * machine holding a role on this one. It manages the solar system's
 * beings: the roles they hold on targets, the roles offered to them
 * (role invites), machines and their credentials, and deletes beings and
 * targets. A target names the targets it is within, nearest first, so
 * ZanAuth keeps its parent: who holds a role above it, and what is
 * beneath it, are then ZanAuth's to answer. A target URI is the code of
 * one of the solar system's target types, a colon and the app's own
 * id for the target; a client given its app's target types declares them
 * the first time ZanAuth finds one missing, so a new solar system works
 * from the app's first call. Each call answers what ZanAuth answered,
 * typed, or why it was refused (CustomerAreaRefusal).
 *
 * This class is what an app usually needs. Everything in the API is in the
 * classes of calls beside it, such as ZanAuthTargets and ZanAuthBeings,
 * which take a CustomerAreaConnection.
 */
final readonly class ZanAuthCustomerArea
{
    /** The number ZanAuth's API takes for a machine's kind of account. */
    private const int MACHINE_KIND = 2;

    /** The shortest a being's token lifetime may be set to, in minutes. */
    public const int SHORTEST_TOKEN_LIFETIME = 1;

    /** The longest a being's token lifetime may be set to, in minutes: an hour. */
    public const int LONGEST_TOKEN_LIFETIME = 60;

    /** The body fields of a role invite that a caller looks for among a refusal's (CustomerAreaRefusal::$fields). */
    public const string EMAIL = 'email';
    public const string EMAIL_LANGUAGE = 'email_language';
    private const string TARGETS = 'targets';
    private const string ROLES = 'roles';
    private const string ROWS = 'rows';
    private const string USERNAME = 'username';

    /** How many lines a page of a target's tree holds: the most a paginated search gives (ResultsPerPage). */
    private const int WITHIN_RESULTS_PER_PAGE = 100;
    private const string TARGET_URI = 'target_uri';
    private const string TARGET_TYPES_PATH = '/target_types';
    private const string TOKEN_LIFETIME = 'token_lifetime';

    /** How many whole role names one roles search is asked for: the most a page holds, so all it finds fit one answer. */
    private const int ROLE_NAMES_PER_SEARCH = 100;

    /** How many target URIs one lookup of a being's roles names: the most ZanAuth takes in one. */
    public const int TARGET_URIS_PER_ROLES_LOOKUP = 200;

    /** How many beings one search by id names: the most ZanAuth takes in one, and the most a page of a search holds. */
    public const int BEING_IDS_PER_SEARCH = 100;

    /** How long a call waits for ZanAuth's whole answer unless the client is given its own while. */
    public const int ANSWER_WITHIN_SECONDS = 15;

    /** What every call this client makes goes through. */
    private CustomerAreaConnection $connection;

    public function __construct(
        /** Where ZanAuth's customer area answers, one of its own hostnames, such as https://zanauth.com. */ string $origin,
        private int $galaxyId,
        private int $solarSystemId,
        AccessTokenSource $tokens,
        /** How long each call waits for the whole answer: shorter for a caller that serves a request while it waits. */ int $answerWithinSeconds = self::ANSWER_WITHIN_SECONDS,
        /** @var list<TargetTypeDeclaration> The app's target types, parents first: declared, and the call asked again once, whenever ZanAuth refuses a target URI because one is missing. */ private array $targetTypes = [],
        /** Whether the addresses it reaches (the issuer, the endpoint) must be public: true unless you pass false, for an issuer or endpoint of your own at an internal address. */ bool $publicAddressesOnly = true,
    ) {
        $this->connection = new CustomerAreaConnection(
            origin: $origin,
            tokens: $tokens,
            answerWithinSeconds: $answerWithinSeconds,
            publicAddressesOnly: $publicAddressesOnly,
        );
    }

    /**
     * The roles among `$roleNames` that the solar system has and gives on
     * a target, by name: a name it lacks, or a role given on no target, is
     * left out. ZanAuth finds them by their whole names, a page of them at
     * a time, so a call reads only the roles named.
     *
     * @param list<string> $roleNames
     *
     * @return array<string, int>|CustomerAreaRefusal Role name => role id.
     */
    public function targetRoleIds(array $roleNames): array|CustomerAreaRefusal
    {
        $ids = [];
        $chunks = array_chunk(
            array: array_values(array: array_unique(array: $roleNames)),
            length: self::ROLE_NAMES_PER_SEARCH,
        );
        foreach ($chunks as $names) {
            $page = $this->call(
                requestType: CurlRequestType::POST_JSON,
                path: '/roles/search',
                body: [
                    'role_names' => $names,
                    'results_per_page' => self::ROLE_NAMES_PER_SEARCH,
                ],
            );
            if ($page instanceof CustomerAreaRefusal) {
                return $page;
            }
            foreach (AnswerValues::list(value: $page[self::ROWS] ?? null) as $role) {
                if (($role['requires_target'] ?? null) === true) {
                    $ids[(string)$role['name']] = (int)$role['role_id'];
                }
            }
        }
        return $ids;
    }

    /**
     * The role named `$roleName` that the solar system gives without a
     * target; null when it has none of that name. It takes planets:read.
     */
    public function plainRoleId(string $roleName): int|CustomerAreaRefusal|null
    {
        $page = $this->call(
            requestType: CurlRequestType::POST_JSON,
            path: '/roles/search',
            body: [
                'role_names' => [$roleName],
                'results_per_page' => self::ROLE_NAMES_PER_SEARCH,
            ],
        );
        if ($page instanceof CustomerAreaRefusal) {
            return $page;
        }
        foreach (AnswerValues::list(value: $page[self::ROWS] ?? null) as $role) {
            if (($role['name'] ?? null) === $roleName && ($role['requires_target'] ?? null) === false) {
                return (int)$role['role_id'];
            }
        }
        return null;
    }

    /**
     * Set the roles a being holds without a target: these and no others.
     * Null once set.
     *
     * @param list<int> $roleIds
     */
    public function setBeingRoles(
        int $beingId,
        array $roleIds,
    ): ?CustomerAreaRefusal {
        $answer = $this->call(
            requestType: CurlRequestType::PUT_JSON,
            path: "/beings/{$beingId}/roles",
            body: ['role_ids' => $roleIds],
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /** One being: whether it is a machine, its roles on targets and how long its credentials' tokens last; its credentials are credentialsOf()'s, a page at a time. */
    public function being(int $beingId): BeingDetails|CustomerAreaRefusal
    {
        $page = $this->call(
            requestType: CurlRequestType::GET,
            path: "/beings/{$beingId}",
        );
        if ($page instanceof CustomerAreaRefusal) {
            return $page;
        }
        return new BeingDetails(
            beingId: $beingId,
            // BeingKind: 2 is a machine.
            machine: ($page['kind'] ?? null) === 2,
            targets: self::targetRoles(
                lines: $page[self::TARGETS] ?? null,
            ),
            plainRoleIds: AnswerValues::ids(value: $page['plain_role_ids'] ?? null),
            tokenLifetime: self::minutes(
                value: $page[self::TOKEN_LIFETIME] ?? null,
            ),
            username: is_string($page[self::USERNAME] ?? null)
                ? $page[self::USERNAME]
                : null,
        );
    }

    /**
     * Set how long, in minutes, the tokens a being's programs get with its
     * credentials last, from SHORTEST_TOKEN_LIFETIME to
     * LONGEST_TOKEN_LIFETIME; null follows the solar system's token
     * lifetime. Its lifetime as saved.
     */
    public function setTokenLifetime(
        int $beingId,
        ?int $minutes,
    ): int|CustomerAreaRefusal|null {
        $answer = $this->call(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/beings/{$beingId}",
            body: [self::TOKEN_LIFETIME => $minutes],
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : self::minutes(
                value: $answer[self::TOKEN_LIFETIME] ?? null,
            );
    }

    /**
     * Give a being roles on a target, named by its URI and, when new, its
     * display name, and the targets it is within, nearest first; roles it
     * holds there stay. ZanAuth gives them at once to a machine, and to a
     * person who already holds a role on the target or on one it is
     * within, or who gets the first role on a new target within none, as
     * making something gives its maker; anyone else is offered them
     * (offerRoles()), and this is refused.
     *
     * @param list<TargetName> $parents
     * @param list<int> $roleIds
     *
     * @return list<TargetRoles>|CustomerAreaRefusal Its roles on targets as they now stand.
     */
    public function giveTargetRoles(
        int $beingId,
        string $targetUri,
        string $displayName,
        array $parents,
        array $roleIds,
    ): array|CustomerAreaRefusal {
        $answer = $this->call(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/targets",
            body: [
                self::TARGET_URI => $targetUri,
                'display_name' => $displayName,
                'parents' => self::parents(parents: $parents),
                'role_ids' => $roleIds,
            ],
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : self::targetRoles(lines: $answer[self::TARGETS] ?? null);
    }

    /**
     * Take one role on one target from a being.
     *
     * @return list<TargetRoles>|CustomerAreaRefusal Its roles on targets as they now stand.
     */
    public function removeTargetRole(
        int $beingId,
        int $targetId,
        int $roleId,
    ): array|CustomerAreaRefusal {
        $answer = $this->call(
            requestType: CurlRequestType::DELETE,
            path: "/beings/{$beingId}/targets/{$targetId}/roles/{$roleId}",
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : self::targetRoles(lines: $answer[self::TARGETS] ?? null);
    }

    /**
     * The beings holding roles on a target, named by its URI; none when no
     * target has that URI yet.
     *
     * @return list<TargetHolder>|CustomerAreaRefusal
     */
    public function targetHolders(string $targetUri): array|CustomerAreaRefusal
    {
        $target = $this->target(targetUri: $targetUri);
        return $target instanceof TargetDetails
            ? $target->holders
            : $target
            ?? [];
    }

    /** The target a URI names, with the beings holding roles on it; null when no target has that URI. */
    public function target(string $targetUri): TargetDetails|CustomerAreaRefusal|null
    {
        $found = $this->call(
            requestType: CurlRequestType::POST_JSON,
            path: '/targets/search',
            body: ['exact_uri' => $targetUri],
        );
        if ($found instanceof CustomerAreaRefusal) {
            return $found;
        }
        $targetId = null;
        foreach (AnswerValues::list(value: $found[self::ROWS] ?? null) as $row) {
            if (($row['uri'] ?? null) === $targetUri) {
                $targetId = (int)$row['target_id'];
            }
        }
        if ($targetId === null) {
            return null;
        }
        $page = $this->call(
            requestType: CurlRequestType::GET,
            path: "/targets/{$targetId}",
        );
        if ($page instanceof CustomerAreaRefusal) {
            // Deleted since it was found.
            return $page->status === 404 ? null : $page;
        }
        return new TargetDetails(
            targetId: $targetId,
            holders: self::holders(
                lines: $page['holders'] ?? null,
                targetUri: $targetUri,
            ),
            roleInvites: self::roleInvites(
                lines: $page['role_invites'] ?? null,
                targetUri: $targetUri,
            ),
            usernameEmailRule: self::usernameEmailRule(
                value: $page['username_email_option'] ?? null,
            ),
        );
    }

    /**
     * One page of the roles held on a target named by its URI and on
     * every target beneath it, one line per role held, each saying which
     * being holds it and on which target, in the order they were given:
     * page `$page` of a hundred (or of `$resultsPerPage`, one of the sizes
     * a paginated search takes), of `$beingId` only given one, and only
     * `$levelsBeneath` levels beneath the target given that (0 for the
     * target itself). Null when no target has that URI. A caller that
     * needs every line asks for the next page (TargetsWithin::$nextPage)
     * once it is done with this one.
     */
    public function within(
        string $targetUri,
        int $page = 1,
        ?int $beingId = null,
        ?int $levelsBeneath = null,
        ?int $resultsPerPage = null,
    ): TargetsWithin|CustomerAreaRefusal|null {
        $body =
            self::withinBody(
                targetUri: $targetUri,
                page: $page,
                levelsBeneath: $levelsBeneath,
            ) + ($beingId === null ? [] : ['being_id' => (string)$beingId]);
        if ($resultsPerPage !== null) {
            $body['results_per_page'] = $resultsPerPage;
        }
        $answer = $this->call(
            requestType: CurlRequestType::POST_JSON,
            path: '/targets/within',
            body: $body,
        );
        if ($answer instanceof CustomerAreaRefusal) {
            return $answer->status === 404 ? null : $answer;
        }
        return new TargetsWithin(
            targetId: AnswerValues::id(
                value: $answer['target_id'] ?? null,
            ) ?? throw new UnexpectedValueException(
                message: 'ZanAuth answered a target within without its id.',
            ),
            holders: self::holders(
                lines: $answer['holders'] ?? null,
                targetUri: null,
            ),
            usernameEmailRule: self::usernameEmailRule(
                value: $answer['username_email_option'] ?? null,
            ),
            nextPage: self::nextPage(answer: $answer),
            totalResults: self::totalResults(answer: $answer),
        );
    }

    /**
     * One page of the role invites not accepted on a target named by its
     * URI and on every target beneath it, each saying which target it is
     * on, in the order they were sent: page `$page` of a hundred, the one
     * with `$roleInviteId` only given one, and only `$levelsBeneath`
     * levels beneath the target given that. Null when no target has that
     * URI.
     */
    public function roleInvitesWithin(
        string $targetUri,
        int $page = 1,
        ?int $roleInviteId = null,
        ?int $levelsBeneath = null,
    ): TargetRoleInvitesWithin|CustomerAreaRefusal|null {
        $answer = $this->call(
            requestType: CurlRequestType::POST_JSON,
            path: '/targets/within/role_invites',
            body: self::withinBody(
                targetUri: $targetUri,
                page: $page,
                levelsBeneath: $levelsBeneath,
            )
                + (
                    $roleInviteId === null
                        ? []
                        : ['role_invite_id' => (string)$roleInviteId]
                ),
        );
        if ($answer instanceof CustomerAreaRefusal) {
            return $answer->status === 404 ? null : $answer;
        }
        return new TargetRoleInvitesWithin(
            targetId: AnswerValues::id(
                value: $answer['target_id'] ?? null,
            ) ?? throw new UnexpectedValueException(
                message: 'ZanAuth answered the role invites within a target without its id.',
            ),
            roleInvites: self::roleInvites(
                lines: $answer['role_invites'] ?? null,
                targetUri: null,
            ),
            nextPage: self::nextPage(answer: $answer),
        );
    }

    /**
     * What every search of a target's tree is sent: the target's URI, the
     * page of a hundred, and the depth, given one.
     *
     * @return array<string, int|string>
     */
    private static function withinBody(
        string $targetUri,
        int $page,
        ?int $levelsBeneath,
    ): array {
        return (
            [
                'uri' => $targetUri,
                'page' => $page,
                'results_per_page' => self::WITHIN_RESULTS_PER_PAGE,
            ]
                + (
                    $levelsBeneath === null
                        ? []
                        : ['levels_beneath' => $levelsBeneath]
                )
        );
    }

    /**
     * The page after the one a paginated search answered; null on its
     * last page.
     *
     * @param array<string, mixed> $answer
     */
    private static function nextPage(array $answer): ?int
    {
        $pagination = $answer['pagination'] ?? null;
        $next = is_array($pagination)
            ? $pagination['next_page'] ?? null
            : null;
        return is_int($next) ? $next : null;
    }

    /**
     * How many results a paginated search found on every page; 0 when
     * the answer did not say.
     *
     * @param array<string, mixed> $answer
     */
    private static function totalResults(array $answer): int
    {
        $pagination = $answer['pagination'] ?? null;
        $total = is_array($pagination)
            ? $pagination['total_results'] ?? null
            : null;
        return is_int($total) ? $total : 0;
    }

    /**
     * Name a target by its URI, display name, and the targets it is within,
     * nearest first: creates it when new, or updates its display name and
     * missing parent when it already exists.
     *
     * @param list<TargetName> $parents
     */
    public function nameTarget(
        string $targetUri,
        string $displayName,
        array $parents = [],
    ): NamedTargetSummary|CustomerAreaRefusal {
        $answer = $this->call(
            requestType: CurlRequestType::POST_JSON,
            path: '/targets',
            body: [
                self::TARGET_URI => $targetUri,
                'display_name' => $displayName,
                'parents' => self::parents(parents: $parents),
            ],
        );
        if ($answer instanceof CustomerAreaRefusal) {
            return $answer;
        }
        return self::namedTargetSummary(
            answer: $answer,
            fallbackUri: $targetUri,
            fallbackDisplayName: $displayName,
        );
    }

    /** Rename an existing target by its id; its URI stays. */
    public function renameTarget(
        int $targetId,
        string $displayName,
    ): NamedTargetSummary|CustomerAreaRefusal {
        $answer = $this->call(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/targets/{$targetId}",
            body: ['display_name' => $displayName],
        );
        if ($answer instanceof CustomerAreaRefusal) {
            return $answer;
        }
        return self::namedTargetSummary(
            answer: $answer,
            fallbackUri: '',
            fallbackDisplayName: $displayName,
        );
    }

    /**
     * Set the exact target-scoped roles a being holds on one target in one
     * transaction; an empty list removes them from the target. When
     * `$mustKeepRoleId` is given, ZanAuth refuses to take that role from
     * its last holder on the target.
     *
     * @param list<int> $roleIds
     */
    public function setTargetMemberRoles(
        int $targetId,
        int $beingId,
        array $roleIds,
        ?int $mustKeepRoleId = null,
    ): TargetMemberRolesSaved|CustomerAreaRefusal {
        $answer = $this->call(
            requestType: CurlRequestType::PUT_JSON,
            path: "/targets/{$targetId}/members/{$beingId}",
            body: [
                'role_ids' => $roleIds,
                'must_keep_role_id' => $mustKeepRoleId,
            ],
        );
        if ($answer instanceof CustomerAreaRefusal) {
            return $answer;
        }
        return new TargetMemberRolesSaved(
            roleIds: AnswerValues::ids(value: $answer['role_ids'] ?? null),
            lastKeptHolder: ($answer['last_kept_holder'] ?? null) === true,
        );
    }

    /** Delete a target and every target beneath it, and with them the roles held and offered there; null once deleted. */
    public function deleteTarget(int $targetId): ?CustomerAreaRefusal
    {
        $answer = $this->call(
            requestType: CurlRequestType::DELETE,
            path: "/targets/{$targetId}",
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * A target's whole billing summary in ZanAuth, in one call: the plans it
     * holds now and the subscriptions covering it, each with the buyer it
     * holds it through ("which plan does this target hold, and through
     * whom"), and each subscription it is the buyer of with every target
     * that covers ("what does this buyer cover"). An agency's lookup is
     * what an app shows for each of its organizations.
     */
    public function targetBillingSummary(string $targetUri): TargetBillingSummary|CustomerAreaRefusal
    {
        $page = $this->call(
            requestType: CurlRequestType::POST_JSON,
            path: '/targets/billing_summary',
            body: ['uri' => $targetUri],
        );
        if ($page instanceof CustomerAreaRefusal) {
            return $page;
        }
        $coverages = [];
        foreach (AnswerValues::list(value: $page['coverages'] ?? null) as $line) {
            $coverages[] = new TargetCoverage(
                subscriptionId: AnswerValues::requiredId(
                    value: $line['subscription_id'] ?? null,
                ),
                buyerTargetId: AnswerValues::requiredId(
                    value: $line['buyer_target_id'] ?? null,
                ),
                buyerTargetUri: (string)($line['buyer_target_uri'] ?? ''),
                coveredTargetId: AnswerValues::requiredId(
                    value: $line['covered_target_id'] ?? null,
                ),
                coveredTargetUri: (string)($line['covered_target_uri'] ?? ''),
                coveredDisplayName: (string)(
                    $line['covered_display_name']
                    ?? ''
                ),
                planId: AnswerValues::requiredId(value: $line['plan_id'] ?? null),
                planCode: is_string($line['plan_code'] ?? null)
                    ? $line['plan_code']
                    : null,
                planName: (string)($line['plan_name'] ?? ''),
                subscriptionState: self::subscriptionState(
                    value: $line['subscription_status'] ?? null,
                ),
                active: ($line['active'] ?? null) === true,
                endsWithPeriod: ($line['ends_with_period'] ?? null) === true,
                // ZanAuth wrote `cancelled_on_its_own` until December 2026; both are read.
                canceledOnItsOwn: ($line['canceled_on_its_own'] ?? $line['cancelled_on_its_own'] ?? null)
                    === true,
                currentPeriodEnd: is_int($line['current_period_end'] ?? null)
                    ? $line['current_period_end']
                    : null,
                unitPriceLabel: (string)($line['unit_price_label'] ?? ''),
            );
        }
        $subscriptions = [];
        foreach (AnswerValues::list(value: $page['subscriptions'] ?? null) as $line) {
            $covered = [];
            foreach (AnswerValues::list(value: $line['covered'] ?? null) as $target) {
                $covered[] = new BoughtCoverage(
                    targetId: AnswerValues::requiredId(
                        value: $target['target_id'] ?? null,
                    ),
                    targetUri: (string)($target['target_uri'] ?? ''),
                    active: ($target['active'] ?? null) === true,
                    endsWithPeriod: ($target['ends_with_period'] ?? null)
                        === true,
                    // ZanAuth wrote `cancelled_on_its_own` until December 2026; both are read.
                    canceledOnItsOwn: ($target['canceled_on_its_own'] ?? $target['cancelled_on_its_own'] ?? null)
                        === true,
                );
            }
            $subscriptions[] = new BoughtSubscription(
                subscriptionId: AnswerValues::requiredId(
                    value: $line['subscription_id'] ?? null,
                ),
                planId: AnswerValues::requiredId(value: $line['plan_id'] ?? null),
                planCode: is_string($line['plan_code'] ?? null)
                    ? $line['plan_code']
                    : null,
                planName: (string)($line['plan_name'] ?? ''),
                state: self::subscriptionState(value: $line['status'] ?? null),
                cancelsAtPeriodEnd: ($line['cancels_at_period_end'] ?? null)
                    === true,
                currentPeriodEnd: is_int($line['current_period_end'] ?? null)
                    ? $line['current_period_end']
                    : null,
                unitAmount: is_int($line['unit_amount'] ?? null)
                    ? $line['unit_amount']
                    : 0,
                currencyNumber: is_int($line['currency'] ?? null)
                    ? $line['currency']
                    : 0,
                covered: $covered,
            );
        }
        $plansOnSale = [];
        foreach (AnswerValues::list(value: $page['plans_on_sale'] ?? null) as $line) {
            $plansOnSale[] = new PlanOnSale(
                planId: AnswerValues::requiredId(value: $line['plan_id'] ?? null),
                planCode: is_string($line['plan_code'] ?? null)
                    ? $line['plan_code']
                    : null,
                planName: (string)($line['plan_name'] ?? ''),
                unitAmount: is_int($line['unit_amount'] ?? null)
                    ? $line['unit_amount']
                    : 0,
                currencyNumber: is_int($line['currency'] ?? null)
                    ? $line['currency']
                    : 0,
                coveredTargetTypeCode: is_string(
                    $line['covered_target_type_code'] ?? null,
                )
                    ? $line['covered_target_type_code']
                    : null,
            );
        }
        return new TargetBillingSummary(
            targetId: AnswerValues::id(value: $page['target_id'] ?? null),
            uri: (string)($page['uri'] ?? $targetUri),
            planCodes: AnswerValues::strings(value: $page['plan_codes'] ?? null),
            coverages: $coverages,
            subscriptions: $subscriptions,
            billingUrl: is_string($page['billing_url'] ?? null)
                ? $page['billing_url']
                : null,
            plansOnSale: $plansOnSale,
        );
    }

    /**
     * Start a TARGET plan checkout (or add a child target onto an existing
     * parent target's active subscription), returning the checkout or billing
     * URL to send the payer to.
     *
     * @param list<TargetName> $parents
     */
    public function startTargetSubscription(
        int $planId,
        string $targetUri,
        ?string $displayName = null,
        array $parents = [],
        ?string $coveredTargetUri = null,
        ?string $coveredDisplayName = null,
        ?string $returnUrl = null,
    ): string|CustomerAreaRefusal {
        $body = [
            'plan_id' => $planId,
            self::TARGET_URI => $targetUri,
            'parents' => self::parents(parents: $parents),
        ];
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        if ($coveredTargetUri !== null) {
            $body['covered_target_uri'] = $coveredTargetUri;
        }
        if ($coveredDisplayName !== null) {
            $body['covered_display_name'] = $coveredDisplayName;
        }
        if ($returnUrl !== null) {
            $body['return_url'] = $returnUrl;
        }
        $answer = $this->call(
            requestType: CurlRequestType::POST_JSON,
            path: '/plans/subscriptions',
            body: $body,
        );
        if ($answer instanceof CustomerAreaRefusal) {
            return $answer;
        }
        $url = $answer['checkout_url'] ?? null;
        return is_string(value: $url) && $url !== ''
            ? $url
            : throw new UnexpectedValueException(
                message: 'ZanAuth started a target subscription without answering a checkout URL.',
            );
    }

    /**
     * The roles a being holds on each of the targets named by URI, on
     * exactly that target and never through one above it: target URI to
     * role names, only for the URIs on which it holds a role. A URI that
     * names no target answers as one it holds nothing on. An app asks this
     * for a thing whose nearest listed ancestor the being's token names in
     * `za:held_beneath:` (AccessTokenClaims::heldBeneath()), with the
     * thing's URI and those it is within, and maps the names through the
     * token's own rolePermissions. One call for each
     * TARGET_URIS_PER_ROLES_LOOKUP URIs; a being the solar system does
     * not have is a 404 refusal. A client made with a short
     * `answerWithinSeconds` bounds each call, and a refusal whose
     * unavailable() is true (no answer in time, or ZanAuth failing) is the
     * caller's to decide on.
     *
     * @param list<string> $targetUris
     *
     * @return array<string, list<string>>|CustomerAreaRefusal
     */
    public function rolesOnTargets(
        int $beingId,
        array $targetUris,
    ): array|CustomerAreaRefusal {
        $rolesByUri = [];
        $chunks = array_chunk(
            array: array_values(array: array_unique(array: $targetUris)),
            length: self::TARGET_URIS_PER_ROLES_LOOKUP,
        );
        foreach ($chunks as $uris) {
            $answer = $this->call(
                requestType: CurlRequestType::POST_JSON,
                path: "/beings/{$beingId}/target_roles/search",
                body: ['target_uris' => $uris],
            );
            if ($answer instanceof CustomerAreaRefusal) {
                return $answer;
            }
            foreach (AnswerValues::list(value: $answer[self::TARGETS] ?? null) as $line) {
                $uri = $line['uri'] ?? null;
                if (is_string($uri)) {
                    $rolesByUri[$uri] = AnswerValues::strings(
                        value: $line[self::ROLES] ?? null,
                    );
                }
            }
        }
        return $rolesByUri;
    }

    /**
     * Remove every role a being holds on a target named by its URI and on
     * every target beneath it, and take back every role invite offered to
     * it there and not accepted; with `$withTargetItself` false, those on
     * the target itself stay. ZanAuth works for a while in each call and
     * says whether some may be left (RolesWithinRemoved::$moreToRemove):
     * the caller sends the same call again until it is false. Null when
     * the solar system has no such being or no target has that URI, so
     * nothing of it is there. A ZanAuth without this call refuses it with
     * routeMissing() true.
     */
    public function removeRolesWithin(
        int $beingId,
        string $targetUri,
        bool $withTargetItself = true,
    ): RolesWithinRemoved|CustomerAreaRefusal|null {
        $answer = $this->call(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/target_roles/removal",
            body: [
                self::TARGET_URI => $targetUri,
                'with_target_itself' => $withTargetItself,
            ],
        );
        if ($answer instanceof CustomerAreaRefusal) {
            $nothingThere = $answer->status === 404 && !$answer->routeMissing();
            return $nothingThere ? null : $answer;
        }
        return new RolesWithinRemoved(
            rolesRemoved: (int)($answer['roles_removed'] ?? 0),
            roleInvitesTakenBack: (int)(
                $answer['role_invites_taken_back']
                ?? 0
            ),
            moreToRemove: ($answer['more_to_remove'] ?? true) !== false,
        );
    }

    /**
     * The beings of the solar system among those named by id, such as the
     * callers a log names, by id: one search for each
     * BEING_IDS_PER_SEARCH ids. An id the solar system has no being for
     * is absent.
     *
     * @param list<int> $beingIds
     *
     * @return array<int, BeingEntry>|CustomerAreaRefusal
     */
    public function beingsByIds(array $beingIds): array|CustomerAreaRefusal
    {
        $beings = [];
        $chunks = array_chunk(
            array: array_values(array: array_unique(array: $beingIds)),
            length: self::BEING_IDS_PER_SEARCH,
        );
        foreach ($chunks as $ids) {
            $found = $this->call(
                requestType: CurlRequestType::POST_JSON,
                path: '/beings/search',
                body: [
                    'being_ids' => array_map('strval', $ids),
                    'results_per_page' => self::BEING_IDS_PER_SEARCH,
                ],
            );
            if ($found instanceof CustomerAreaRefusal) {
                return $found;
            }
            // Only the ids asked for: a ZanAuth from before being_ids ignores them and answers its newest beings.
            $asked = array_flip(array: $ids);
            foreach (AnswerValues::list(value: $found[self::ROWS] ?? null) as $row) {
                $beingId = AnswerValues::id(value: $row['being_id'] ?? null);
                if ($beingId === null || !isset($asked[$beingId])) {
                    continue;
                }
                $kind = $row['kind'] ?? null;
                $beings[$beingId] = new BeingEntry(
                    beingId: $beingId,
                    username: is_string($row[self::USERNAME] ?? null)
                        ? $row[self::USERNAME]
                        : null,
                    statusLabel: is_string($row['status_label'] ?? null)
                        ? $row['status_label']
                        : '',
                    // BeingKind: 2 is a machine; null while the search answers no kind.
                    machine: is_int($kind) ? $kind === 2 : null,
                );
            }
        }
        return $beings;
    }

    /** The being going by a username, exactly, in any case; null when none does. */
    public function beingIdByUsername(string $username): int|CustomerAreaRefusal|null
    {
        $found = $this->call(
            requestType: CurlRequestType::POST_JSON,
            path: '/beings/search',
            body: [self::USERNAME => $username],
        );
        if ($found instanceof CustomerAreaRefusal) {
            return $found;
        }
        foreach (AnswerValues::list(value: $found[self::ROWS] ?? null) as $row) {
            // Only the name asked for: a caller acts on this account, such as by giving it roles.
            $named = $row[self::USERNAME] ?? null;
            if (is_string($named) && strtolower($named) === strtolower($username)) {
                return (int)$row['being_id'];
            }
        }
        return null;
    }

    /**
     * Offer roles on one target, named by its URI and, when new, its
     * display name, and the targets it is within, nearest first, to
     * whoever goes by `username`. Someone who already holds a role on the
     * target or on one it is within is given them at once. Otherwise an
     * account accepts them on its account page, and anyone else is
     * invited to sign up at the planet as it, the offer waiting there,
     * emailed to `email` when one is given. A machine's username is
     * refused, since it cannot accept: give it its roles
     * (giveTargetRoles()).
     *
     * `$emailLanguage`, a ZanLingo language id, is the language of the
     * email to someone without an account; without it that is the
     * language of this request. An account reads its email in the
     * language saved on it.
     *
     * @param list<TargetName> $parents
     * @param list<int> $roleIds
     */
    public function offerRoles(
        string $username,
        ?string $email,
        int $planetId,
        string $targetUri,
        string $displayName,
        array $parents,
        array $roleIds,
        ?int $emailLanguage = null,
    ): RoleInviteMade|CustomerAreaRefusal {
        $answer = $this->call(
            requestType: CurlRequestType::POST_JSON,
            path: '/role_invites',
            body: [
                self::USERNAME => $username,
                self::TARGET_URI => $targetUri,
                'display_name' => $displayName,
                'parents' => self::parents(parents: $parents),
                'role_ids' => $roleIds,
                self::EMAIL => $email,
                'send_email' => $email !== null,
                'planet_id' => $planetId,
                self::EMAIL_LANGUAGE => $emailLanguage,
            ],
        );
        if ($answer instanceof CustomerAreaRefusal) {
            return $answer;
        }
        $given = ($answer['given'] ?? null) === true;
        $roleInviteId = AnswerValues::id(value: $answer['role_invite_id'] ?? null);
        if (!$given && $roleInviteId === null) {
            throw new UnexpectedValueException(
                message: 'ZanAuth made a role invite without answering its id.',
            );
        }
        $link = $answer['link'] ?? null;
        return new RoleInviteMade(
            given: $given,
            roleInviteId: $roleInviteId,
            accountExists: ($answer['user_exists'] ?? null) === true,
            link: is_string(value: $link) ? $link : null,
            emailed: ($answer['emailed'] ?? null) === true,
        );
    }

    /** Take back a role invite not accepted; null once it is gone. */
    public function takeBackRoleInvite(int $roleInviteId): ?CustomerAreaRefusal
    {
        $answer = $this->call(
            requestType: CurlRequestType::DELETE,
            path: "/role_invites/{$roleInviteId}",
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Create a machine named `$name`: its being id and its first static
     * key, which ZanAuth makes with every machine and answers only this
     * once.
     */
    public function createMachine(string $name): NewMachine|CustomerAreaRefusal
    {
        $answer = $this->call(
            requestType: CurlRequestType::POST_JSON,
            path: '/beings',
            body: ['kind' => self::MACHINE_KIND, 'username' => $name],
        );
        if ($answer instanceof CustomerAreaRefusal) {
            return $answer;
        }
        $beingId = AnswerValues::id(value: $answer['being_id'] ?? null);
        $clientId = AnswerValues::id(value: $answer['client_id'] ?? null);
        $credential = $answer['credential'] ?? null;
        $complete =
            $beingId !== null
            && $clientId !== null
            && is_string($credential)
            && $credential !== '';
        return $complete
            ? new NewMachine(
                beingId: $beingId,
                clientId: $clientId,
                credential: $credential,
            )
            : throw new UnexpectedValueException(
                message: 'ZanAuth created a service without answering its being id and first static key.',
            );
    }

    /** Add a credential to a being: a new static key or client secret is in the answer only this once. */
    public function addCredential(
        int $beingId,
        M2mCredentialKind $kind,
        string $name,
        ?string $ipRanges,
        ?string $publicKey,
    ): NewCredential|CustomerAreaRefusal {
        $answer = $this->call(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/credentials",
            body: [
                'kind' => $kind->value,
                'name' => $name,
                'ip_ranges' => $ipRanges,
                'public_key' => $publicKey,
            ],
        );
        if ($answer instanceof CustomerAreaRefusal) {
            return $answer;
        }
        return new NewCredential(
            clientId: (int)($answer['client_id'] ?? 0),
            credential: is_string(
                $answer['credential'] ?? null,
            )
                ? $answer['credential']
                : null,
        );
    }

    /**
     * One page of a being's credentials of one kind, newest first,
     * narrowed by part of their name; `$perPage` is 10, 25, 50 or 100.
     * Each kind is kept apart, so a page lists one kind.
     */
    public function credentialsOf(
        int $beingId,
        M2mCredentialKind $kind,
        ?string $name = null,
        int $page = 1,
        int $perPage = 10,
    ): CredentialPage|CustomerAreaRefusal {
        $answer = $this->call(
            requestType: CurlRequestType::POST_JSON,
            path: "/beings/{$beingId}/credentials/search",
            body: [
                'kind' => $kind->value,
                'name' => $name,
                'page' => $page,
                'results_per_page' => $perPage,
            ],
        );
        if ($answer instanceof CustomerAreaRefusal) {
            return $answer;
        }
        $pagination = $answer['pagination'] ?? [];
        return new CredentialPage(
            credentials: self::credentialLines(lines: $answer[self::ROWS] ?? null),
            page: is_int($pagination['page'] ?? null)
                ? $pagination['page']
                : $page,
            total: is_int($pagination['total_results'] ?? null)
                ? $pagination['total_results']
                : 0,
        );
    }

    /** Revoke one of a being's credentials; null once revoked. */
    public function revokeCredential(
        int $beingId,
        int $clientId,
    ): ?CustomerAreaRefusal {
        $answer = $this->call(
            requestType: CurlRequestType::DELETE,
            path: "/beings/{$beingId}/credentials/{$clientId}",
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /** Delete a being, and with it its credentials, sessions and roles; null once deleted. */
    public function deleteBeing(int $beingId): ?CustomerAreaRefusal
    {
        $answer = $this->call(
            requestType: CurlRequestType::DELETE,
            path: "/beings/{$beingId}",
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Save the solar system's Theme whole, with its dark mode and icon
     * style, from the values its Theme form takes, by each field's name
     * (a color as #rrggbb, a length in rem, a font a stored font's id): a
     * value not sent goes back to Bulma's own. Its sign-in pages are drawn
     * with it from the next one on. Null once saved. It needs
     * settings:write on the solar system.
     *
     * @param array<string, string|int|float|null> $values
     */
    public function saveTheme(array $values): ?CustomerAreaRefusal
    {
        $answer = $this->call(
            requestType: CurlRequestType::PUT_JSON,
            path: '/theme',
            body: $values,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Publish a file's bytes as one image of the solar system's Theme,
     * sent in base64 in the upload's `file` field; ZanAuth checks its type
     * and size as it checks an upload. Null once published. It needs
     * settings:write on the solar system.
     */
    public function uploadThemeImage(
        ThemeImage $image,
        string $bytes,
    ): ?CustomerAreaRefusal {
        $answer = $this->call(
            requestType: CurlRequestType::PUT_JSON,
            path: '/theme/' . $image->value,
            body: ['file' => base64_encode($bytes)],
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * Remove one image of the solar system's Theme; removing one it does
     * not have changes nothing. Null once removed. It needs settings:write
     * on the solar system.
     */
    public function removeThemeImage(ThemeImage $image): ?CustomerAreaRefusal
    {
        $answer = $this->call(
            requestType: CurlRequestType::DELETE,
            path: '/theme/' . $image->value,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * The solar system's target types, oldest first.
     *
     * @return list<TargetType>|CustomerAreaRefusal
     */
    public function targetTypes(): array|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::GET,
            path: self::TARGET_TYPES_PATH,
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : self::targetTypeLines(lines: $answer['target_types'] ?? null);
    }

    /**
     * Declare the app's target types, each one missing created,
     * parents first; each one there stays as it is. Refused when one exists
     * beneath another parent. The target types as they now stand.
     *
     * @param non-empty-list<TargetTypeDeclaration> $targetTypes
     *
     * @return list<TargetType>|CustomerAreaRefusal
     */
    public function declareTargetTypes(array $targetTypes): array|CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::PUT_JSON,
            path: self::TARGET_TYPES_PATH,
            body: [
                'target_types' => array_map(
                    static fn(TargetTypeDeclaration $declared): array => (
                        [
                            'code' => $declared->code,
                            'display_name' => $declared->displayName,
                            'parent_code' => $declared->parentCode,
                        ] +
                        (
                            // Sent only when set, so a declaration without it reads the same to a ZanAuth from before the setting.
                            $declared->rolesLookedUpWhenMany
                                ? ['roles_looked_up_when_many' => true] : []
                        )
                    ),
                    $targetTypes,
                ),
            ],
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : self::targetTypeLines(lines: $answer['target_types'] ?? null);
    }

    /** Create a target type, at the top or beneath another. */
    public function createTargetType(
        string $code,
        string $displayName,
        ?int $parentTargetTypeId = null,
    ): TargetType|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: self::TARGET_TYPES_PATH,
            body: [
                'code' => $code,
                'display_name' => $displayName,
                'parent_target_type_id' => $parentTargetTypeId,
            ],
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : self::targetTypeLine(line: $answer);
    }

    /**
     * Change a target type's display name, or its code while nothing uses
     * the target type; null leaves either as it is.
     */
    public function changeTargetType(
        int $targetTypeId,
        ?string $code = null,
        ?string $displayName = null,
    ): TargetType|CustomerAreaRefusal {
        $body = [];
        if ($code !== null) {
            $body['code'] = $code;
        }
        if ($displayName !== null) {
            $body['display_name'] = $displayName;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PATCH_JSON,
            path: self::TARGET_TYPES_PATH . "/{$targetTypeId}",
            body: $body,
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : self::targetTypeLine(line: $answer);
    }

    /** Delete a target type nothing uses; null once deleted. */
    public function deleteTargetType(int $targetTypeId): ?CustomerAreaRefusal
    {
        $answer = $this->send(
            requestType: CurlRequestType::DELETE,
            path: self::TARGET_TYPES_PATH . "/{$targetTypeId}",
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : null;
    }

    /**
     * One page of a target type's targets, by display name, optionally only
     * those directly beneath one target; `$perPage` is 10, 25, 50 or 100.
     */
    public function targetsIn(
        int $targetTypeId,
        ?int $parentTargetId = null,
        int $page = 1,
        int $perPage = 25,
    ): TargetPage|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: '/targets/search',
            body: [
                'target_type_id' => (string)$targetTypeId,
                'parent_target_id' => $parentTargetId === null
                    ? null
                    : (string)$parentTargetId,
                'page' => $page,
                'results_per_page' => $perPage,
            ],
        );
        if ($answer instanceof CustomerAreaRefusal) {
            return $answer;
        }
        $targets = [];
        foreach (AnswerValues::list(value: $answer[self::ROWS] ?? null) as $row) {
            $targets[] = new TargetLine(
                targetId: AnswerValues::requiredId(value: $row['target_id'] ?? null),
                uri: (string)($row['uri'] ?? ''),
                displayName: (string)($row['display_name'] ?? ''),
                targetTypeId: AnswerValues::requiredId(
                    value: $row['target_type_id'] ?? null,
                ),
                parentTargetId: AnswerValues::id(
                    value: $row['parent_target_id'] ?? null,
                ),
            );
        }
        $pagination = $answer['pagination'] ?? [];
        return new TargetPage(
            targets: $targets,
            page: is_int($pagination['page'] ?? null)
                ? $pagination['page']
                : $page,
            pages: is_int(
                $pagination['page_count'] ?? null,
            )
                ? $pagination['page_count']
                : 0,
            total: is_int(
                $pagination['total_results'] ?? null,
            )
                ? $pagination['total_results']
                : 0,
        );
    }

    /**
     * One call under the solar system's path, answered as JSON. When
     * ZanAuth refuses a target URI because the solar system lacks its
     * target type, and the client knows its app's target types, it declares
     * them and asks once more.
     *
     * @param array<string, mixed>|null $body
     *
     * @return array<string, mixed>|CustomerAreaRefusal
     */
    private function call(
        CurlRequestType $requestType,
        string $path,
        ?array $body = null,
    ): array|CustomerAreaRefusal {
        $answer = $this->send(
            requestType: $requestType,
            path: $path,
            body: $body,
        );
        $declareFirst =
            $answer instanceof CustomerAreaRefusal
            && $answer->targetTypeUndeclared()
            && $this->targetTypes !== [];
        if (!$declareFirst) {
            return $answer;
        }
        $declared = $this->declareTargetTypes(
            targetTypes: $this->targetTypes,
        );
        if ($declared instanceof CustomerAreaRefusal) {
            return $declared;
        }
        return $this->send(
            requestType: $requestType,
            path: $path,
            body: $body,
        );
    }

    /**
     * One call under the solar system's path, answered as JSON; a
     * refusal, ZanAuth's message with it, otherwise.
     *
     * @param array<string, mixed>|null $body
     *
     * @return array<string, mixed>|CustomerAreaRefusal
     */
    private function send(
        CurlRequestType $requestType,
        string $path,
        #[SensitiveParameter] ?array $body = null,
    ): array|CustomerAreaRefusal {
        return $this->connection->send(
            requestType: $requestType,
            path: "/galaxies/{$this->galaxyId}/solar_systems/{$this->solarSystemId}" . $path,
            body: $body,
        );
    }

    /**
     * A target's id, URI and display name, as naming or renaming it answers.
     *
     * @param array<string, mixed> $answer
     */
    private static function namedTargetSummary(
        array $answer,
        string $fallbackUri,
        string $fallbackDisplayName,
    ): NamedTargetSummary {
        $targetId = AnswerValues::id(value: $answer['target_id'] ?? null);
        if ($targetId === null) {
            throw new UnexpectedValueException(
                message: 'ZanAuth answered a target name without its id.',
            );
        }
        $uri = $answer['uri'] ?? null;
        $displayName = $answer['display_name'] ?? null;
        return new NamedTargetSummary(
            targetId: $targetId,
            uri: is_string($uri) ? $uri : $fallbackUri,
            displayName: is_string($displayName)
                ? $displayName
                : $fallbackDisplayName,
        );
    }

    /**
     * The targets a target is within, as a call names them.
     *
     * @param list<TargetName> $parents
     *
     * @return list<array{uri: string, display_name: string}>
     */
    private static function parents(array $parents): array
    {
        return array_map(
            static fn(TargetName $parent): array => [
                'uri' => $parent->uri,
                'display_name' => $parent->displayName,
            ],
            $parents,
        );
    }

    /**
     * The holders a target's page answered, each on `targetUri`, or, given
     * none, on the target its line names.
     *
     * @return list<TargetHolder>
     */
    private static function holders(mixed $lines, ?string $targetUri): array
    {
        $holders = [];
        foreach (AnswerValues::list(value: $lines) as $holder) {
            $holders[] = new TargetHolder(
                beingId: (int)$holder['being_id'],
                username: is_string(
                    $holder[self::USERNAME] ?? null,
                )
                    ? $holder[self::USERNAME]
                    : null,
                // BeingKind: 2 is a machine.
                machine: ($holder['kind'] ?? null) === 2,
                roles: AnswerValues::strings(value: $holder[self::ROLES] ?? null),
                targetUri: $targetUri ?? (string)(
                    $holder[self::TARGET_URI]
                    ?? ''
                ),
                targetDisplayName: is_string(
                    $holder['target_display_name'] ?? null,
                )
                    ? $holder['target_display_name']
                    : null,
                rolesHeldWithin: is_int(
                    $holder['roles_held_within'] ?? null,
                )
                    ? $holder['roles_held_within']
                    : null,
            );
        }
        return $holders;
    }

    /**
     * The role invites a target's page answered, each on `targetUri`,
     * or, given none, on the target its line names.
     *
     * @return list<TargetRoleInvite>
     */
    private static function roleInvites(
        mixed $lines,
        ?string $targetUri,
    ): array {
        $roleInvites = [];
        foreach (AnswerValues::list(value: $lines) as $roleInvite) {
            $roleInvites[] = new TargetRoleInvite(
                roleInviteId: (int)$roleInvite['role_invite_id'],
                username: is_string($roleInvite[self::USERNAME] ?? null)
                    ? $roleInvite[self::USERNAME]
                    : null,
                roles: AnswerValues::strings(value: $roleInvite[self::ROLES] ?? null),
                status: (int)($roleInvite['status'] ?? 0),
                targetUri: $targetUri ?? (string)(
                    $roleInvite[self::TARGET_URI]
                    ?? ''
                ),
                beingId: AnswerValues::id(value: $roleInvite['being_id'] ?? null),
            );
        }
        return $roleInvites;
    }

    /** @return list<TargetRoles> */
    private static function targetRoles(mixed $lines): array
    {
        $targets = [];
        foreach (AnswerValues::list(value: $lines) as $line) {
            $roles = [];
            foreach (AnswerValues::list(value: $line[self::ROLES] ?? null) as $role) {
                $roles[(int)$role['role_id']] = (string)$role['name'];
            }
            $targets[] = new TargetRoles(
                targetId: (int)$line['target_id'],
                uri: (string)$line['uri'],
                displayName: (string)$line['display_name'],
                roles: $roles,
            );
        }
        return $targets;
    }

    /** @return list<CredentialLine> */
    private static function credentialLines(mixed $lines): array
    {
        $credentials = [];
        foreach (AnswerValues::list(value: $lines) as $line) {
            $answered = (string)($line['kind'] ?? '');
            $credentials[] = new CredentialLine(
                clientId: (int)$line['client_id'],
                kind: M2mCredentialKind::tryFrom($answered) ?? $answered,
                name: (string)$line['name'],
                ipRanges: (string)($line['ip_ranges'] ?? ''),
            );
        }
        return $credentials;
    }

    /** @return list<TargetType> The target types a list ZanAuth answered holds. */
    private static function targetTypeLines(mixed $lines): array
    {
        $targetTypes = [];
        foreach (AnswerValues::list(value: $lines) as $line) {
            $targetTypes[] = self::targetTypeLine(line: $line);
        }
        return $targetTypes;
    }

    /** @param array<array-key, mixed> $line */
    private static function targetTypeLine(array $line): TargetType
    {
        return new TargetType(
            targetTypeId: AnswerValues::requiredId(
                value: $line['target_type_id'] ?? null,
            ),
            code: (string)($line['code'] ?? ''),
            displayName: (string)($line['display_name'] ?? ''),
            parentTargetTypeId: AnswerValues::id(
                value: $line['parent_target_type_id'] ?? null,
            ),
            uriPrefix: (string)($line['uri_prefix'] ?? ''),
        );
    }

    /** A subscription's state, by the number ZanAuth answered; the number itself for a state this client does not know. */
    private static function subscriptionState(mixed $value): SubscriptionState|int
    {
        return is_int($value)
            ? SubscriptionState::tryFrom($value) ?? $value
            : throw new UnexpectedValueException(
                message: 'ZanAuth answered a billing summary line without its subscription state.',
            );
    }

    /** The solar system's rule for usernames, by the number ZanAuth answered; the number itself for a rule this client does not know. */
    private static function usernameEmailRule(mixed $value): UsernameEmailRule|int
    {
        return is_int($value)
            ? UsernameEmailRule::tryFrom($value) ?? $value
            : throw new UnexpectedValueException(
                message: 'ZanAuth answered without a username rule.',
            );
    }

    /** A length of time ZanAuth answered in minutes; null for none. */
    private static function minutes(mixed $value): ?int
    {
        return is_int($value) ? $value : null;
    }

    /** Never the token source, nor the last answer. */
    public function __debugInfo(): array
    {
        return [
            'galaxyId' => $this->galaxyId,
            'solarSystemId' => $this->solarSystemId,
            'connection' => $this->connection,
        ];
    }
}
