<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\account\_dto;

use ZanHosting\ZanAuth\customer_area\_dto\FormChoice;
use ZanHosting\ZanAuth\customer_area\AnswerValues;
use function array_map;

/** One of `AccountSatellites::$satellites` (`AccountSatellite` in the API document). */
final readonly class AccountSatellite
{
    /**
     * @internal
     *
     * @param list<string> $permissions
     * @param list<FormChoice> $permissionChoices
     */
    public function __construct(
        /**
         * The satellite's ID, used to change or revoke it. A satellite is the access the user consented to for
         * an external app, or for a planet that requires user consent.
         */
        public int $satelliteId,
        /**
         * For an external app, the name from its client metadata document (or the hostname of its client_id if
         * the document gives no name). For a registered planet, its display name.
         */
        public string $appName,
        /**
         * For an external app, the hostname of its client_id (the URL of its metadata document). For a
         * registered planet, the display name of the solar system that registered it.
         */
        public string $appHost,
        /** The names of the permissions the user allows the app to use. */
        public array $permissions,
        /** The app's allowed permissions, formatted for display. */
        public string $permissionsLabel,
        /**
         * The permissions the user can grant to the app, based on the permissions they have on the satellite's
         * planet.
         */
        public array $permissionChoices,
        /** When the user authorized the app, formatted for display. */
        public string $allowedLabel,
        /**
         * When the app was last used, formatted for display. Reflects the last time the user consented to the
         * app.
         */
        public string $usedLabel,
        /**
         * Path to send a PUT request to update the app's permissions. Ends in ?_method=PUT for HTML form
         * submissions.
         */
        public string $changeUrl,
        /**
         * Path to send a DELETE request to revoke this app's access. Ends in ?_method=DELETE for HTML form
         * submissions.
         */
        public string $revokeUrl,
    ) {}

    /**
     * @internal
     *
     * @param array<array-key, mixed> $answer
     */
    public static function fromAnswer(array $answer): self
    {
        return new self(
            satelliteId: AnswerValues::requiredId(value: $answer['satellite_id'] ?? null),
            appName: AnswerValues::requiredText(value: $answer['app_name'] ?? null),
            appHost: AnswerValues::requiredText(value: $answer['app_host'] ?? null),
            permissions: AnswerValues::strings(value: AnswerValues::requiredArray(
                value: $answer['permissions'] ?? null,
            )),
            permissionsLabel: AnswerValues::requiredText(value: $answer['permissions_label'] ?? null),
            permissionChoices: array_map(
                FormChoice::fromAnswer(...),
                AnswerValues::list(value: AnswerValues::requiredArray(value: $answer['permission_choices'] ?? null)),
            ),
            allowedLabel: AnswerValues::requiredText(value: $answer['allowed_label'] ?? null),
            usedLabel: AnswerValues::requiredText(value: $answer['used_label'] ?? null),
            changeUrl: AnswerValues::requiredText(value: $answer['change_url'] ?? null),
            revokeUrl: AnswerValues::requiredText(value: $answer['revoke_url'] ?? null),
        );
    }
}
