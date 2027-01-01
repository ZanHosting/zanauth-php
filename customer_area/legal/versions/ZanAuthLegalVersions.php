<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\legal\versions;

use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\legal\_dto\LegalDocumentRecord;
use ZanHosting\ZanAuth\customer_area\legal\versions\_dto\LegalDocumentVersionSearchAnswer;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about the versions of one solar system's legal. For what an app usually
 * needs, take ZanAuthCustomerArea.
 */
final readonly class ZanAuthLegalVersions extends SolarSystemCalls
{
    /**
     * List the published versions of a legal document, newest first. The versions' texts are not included;
     * each version's text is on its public page.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     */
    public function list(
        int $documentId,
        ?int $page = null,
        ?int $resultsPerPage = null,
    ): LegalDocumentVersionSearchAnswer|CustomerAreaRefusal {
        $body = [];
        if ($page !== null) {
            $body['page'] = $page;
        }
        if ($resultsPerPage !== null) {
            $body['results_per_page'] = $resultsPerPage;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/legal/{$documentId}/versions/search",
            body: $body,
        );
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : LegalDocumentVersionSearchAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Publish a new version of a custom legal document. You can mark it as a minor edit or require
     * everyone to accept it again on their next sign-in.
     *
     * @param string $text Written in Markdown. You can use headings, lists, bold, italic and links.
     * @param string|null $changeNote A sentence or two on what changed. People asked to accept the new version see it, and it shows in the list of versions.
     * @param bool|null $mustAccept Everyone who accepted an earlier version will be asked to accept this one the next time they sign in. Leave it off for small changes that don't need a new agreement.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function publish(
        int $documentId,
        string $text,
        ?string $changeNote = null,
        ?bool $mustAccept = null,
        ?string $idempotencyKey = null,
    ): LegalDocumentRecord|CustomerAreaRefusal {
        $body = ['text' => $text];
        if ($changeNote !== null) {
            $body['change_note'] = $changeNote;
        }
        if ($mustAccept !== null) {
            $body['must_accept'] = $mustAccept;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/legal/{$documentId}/versions",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : LegalDocumentRecord::fromAnswer(answer: $answer);
    }
}
