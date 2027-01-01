<?php

// Generated from ZanAuth's API document. Do not edit.

declare(strict_types=1);

namespace ZanHosting\ZanAuth\customer_area\legal;

use SensitiveParameter;
use ZanHosting\ZanAuth\customer_area\_dto\CustomerAreaRefusal;
use ZanHosting\ZanAuth\customer_area\_enum\LegalPresentation;
use ZanHosting\ZanAuth\customer_area\_enum\SortDirection;
use ZanHosting\ZanAuth\customer_area\legal\_dto\LegalDocumentRecord;
use ZanHosting\ZanAuth\customer_area\legal\_dto\LegalDocumentSearchAnswer;
use ZanHosting\ZanAuth\customer_area\legal\_dto\LegalOverview;
use ZanHosting\ZanAuth\customer_area\legal\_enum\LegalDocumentKind;
use ZanHosting\ZanAuth\customer_area\legal\_enum\LegalDocumentSortColumn;
use ZanHosting\ZanAuth\customer_area\legal\_enum\LegalTemplate;
use ZanHosting\ZanAuth\customer_area\SolarSystemCalls;
use ZanHosting\ZanCurl\_enum\CurlRequestType;

/**
 * Every call of ZanAuth's API about one solar system's legal. For what an app usually needs, take
 * ZanAuthCustomerArea.
 */
final readonly class ZanAuthLegal extends SolarSystemCalls
{
    /**
     * Create a custom legal document. Its first version is shown at sign-up immediately.
     *
     * @param string $title The name people see, such as "Terms of Service".
     * @param LegalDocumentKind $kind The type of document. Users agree to terms and other documents. A privacy policy only explains how their data is used, so sign-up links to it without asking for agreement.
     * @param LegalPresentation|null $presentation How people agree to this document at sign-up: in the sentence above the sign-up button, or with a checkbox they must check. A privacy policy is always linked as a notice.
     * @param string $text The document's text in Markdown. You can use headings, lists, bold, italic, and links.
     * @param bool|null $mustAccept If yes, existing users must accept it the next time they sign in. New users accept it when they sign up either way.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     * @return int|CustomerAreaRefusal The new record's id.
     */
    public function create(
        string $title,
        LegalDocumentKind $kind,
        string $text,
        ?LegalPresentation $presentation = null,
        ?bool $mustAccept = null,
        ?string $idempotencyKey = null,
    ): int|CustomerAreaRefusal {
        $body = ['title' => $title, 'kind' => $kind->value, 'text' => $text];
        if ($presentation !== null) {
            $body['presentation'] = $presentation->value;
        }
        if ($mustAccept !== null) {
            $body['must_accept'] = $mustAccept;
        }
        return $this->sendForNewId(
            requestType: CurlRequestType::POST_JSON,
            path: '/legal',
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
    }

    /**
     * Enable a ZanAuth legal template using your answers and selected sections. This creates a new
     * document whose first version is shown at sign-up immediately.
     *
     * @param string|null $companyName The company that offers the app, or your own name.
     * @param string|null $appName The name of your app or service as it will appear in the document. Can be left empty only if none of the included sections reference it.
     * @param string|null $appDescription One or two sentences, written the way they should read in the document.
     * @param string|null $contactEmail Where your users can reach you.
     * @param string|null $companyAddress Optional, on one line. If you leave it empty, the document won't show an address.
     * @param string|null $governingLaw The law that governs your terms, written to follow the words "the laws of", such as "England and Wales" or "the State of Delaware, USA".
     * @param int|null $minimumAge The youngest age, in years, at which someone may use your app.
     * @param list<string>|null $sections Select each section that applies to your app. Unselected sections are excluded from the document.
     * @param LegalPresentation|null $presentation How people agree to this document at sign-up: in the sentence above the sign-up button, or with a checkbox they must check. A privacy policy is always linked as a notice.
     * @param bool|null $mustAccept If yes, existing users must accept it the next time they sign in. New users accept it when they sign up either way.
     * @param string|null $changeNote One or two sentences. People who are asked to accept the new version see this, and it also appears in the list of versions.
     * @param bool|null $acceptsNotLegalAdvice Must be true to enable a template: you understand that our templates are a starting point and not legal advice. It is not stored, and publishing a later version ignores it.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     * @return int|CustomerAreaRefusal The new record's id.
     */
    public function enableTemplate(
        LegalTemplate $template,
        ?string $companyName = null,
        ?string $appName = null,
        ?string $appDescription = null,
        #[SensitiveParameter] ?string $contactEmail = null,
        ?string $companyAddress = null,
        ?string $governingLaw = null,
        ?int $minimumAge = null,
        ?array $sections = null,
        ?LegalPresentation $presentation = null,
        ?bool $mustAccept = null,
        ?string $changeNote = null,
        ?bool $acceptsNotLegalAdvice = null,
        ?string $idempotencyKey = null,
    ): int|CustomerAreaRefusal {
        $body = [];
        if ($companyName !== null) {
            $body['company_name'] = $companyName;
        }
        if ($appName !== null) {
            $body['app_name'] = $appName;
        }
        if ($appDescription !== null) {
            $body['app_description'] = $appDescription;
        }
        if ($contactEmail !== null) {
            $body['contact_email'] = $contactEmail;
        }
        if ($companyAddress !== null) {
            $body['company_address'] = $companyAddress;
        }
        if ($governingLaw !== null) {
            $body['governing_law'] = $governingLaw;
        }
        if ($minimumAge !== null) {
            $body['minimum_age'] = $minimumAge;
        }
        if ($sections !== null) {
            $body['sections'] = $sections;
        }
        if ($presentation !== null) {
            $body['presentation'] = $presentation->value;
        }
        if ($mustAccept !== null) {
            $body['must_accept'] = $mustAccept;
        }
        if ($changeNote !== null) {
            $body['change_note'] = $changeNote;
        }
        if ($acceptsNotLegalAdvice !== null) {
            $body['accepts_not_legal_advice'] = $acceptsNotLegalAdvice;
        }
        return $this->sendForNewId(
            requestType: CurlRequestType::POST_JSON,
            path: "/legal/templates/{$template->value}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
    }

    /**
     * Show a legal document's settings, current text, and how many users have accepted its current
     * version. Its version history is listed by the document's versions search.
     */
    public function get(int $documentId): LegalDocumentRecord|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: "/legal/{$documentId}");
        return $answer instanceof CustomerAreaRefusal ? $answer : LegalDocumentRecord::fromAnswer(answer: $answer);
    }

    /**
     * Show the solar system's Legal page and the ZanAuth templates it has not enabled yet. The documents
     * themselves, with acceptance counts, are listed by the legal documents search.
     */
    public function getOverview(): LegalOverview|CustomerAreaRefusal
    {
        $answer = $this->send(requestType: CurlRequestType::GET, path: '/legal');
        return $answer instanceof CustomerAreaRefusal ? $answer : LegalOverview::fromAnswer(answer: $answer);
    }

    /**
     * Search the solar system's legal documents, including retired ones.
     *
     * @param int|null $page The page number to show, starting at 1. Values past the last page return the last page.
     * @param int|null $resultsPerPage How many results to show on each page.
     * @param LegalDocumentSortColumn|null $sortColumn The column to sort the results by. Leave this field empty to use the list's default order. Rows with no value in the chosen column come last in both ascending and descending order. Date columns where an empty value means "not yet" or "never" are the exception. In those columns, rows with no value count as later than any date, so they come first in descending order and last in ascending order.
     * @param SortDirection|null $sortDirection The value asc sorts in ascending order (A to Z, oldest first, smallest first), and the value desc sorts in descending order. Leave it empty to sort in the direction the column sorts in on its first click, which is ascending for most names and descending for most dates and amounts.
     * @param string|null $title Filter by part of the document's title.
     */
    public function list(
        ?int $page = null,
        ?int $resultsPerPage = null,
        ?LegalDocumentSortColumn $sortColumn = null,
        ?SortDirection $sortDirection = null,
        ?string $title = null,
    ): LegalDocumentSearchAnswer|CustomerAreaRefusal {
        $body = [];
        if ($page !== null) {
            $body['page'] = $page;
        }
        if ($resultsPerPage !== null) {
            $body['results_per_page'] = $resultsPerPage;
        }
        if ($sortColumn !== null) {
            $body['sort_column'] = $sortColumn->value;
        }
        if ($sortDirection !== null) {
            $body['sort_direction'] = $sortDirection->value;
        }
        if ($title !== null) {
            $body['title'] = $title;
        }
        $answer = $this->send(requestType: CurlRequestType::POST_JSON, path: '/legal/search', body: $body);
        return $answer instanceof CustomerAreaRefusal
            ? $answer
            : LegalDocumentSearchAnswer::fromAnswer(answer: $answer);
    }

    /**
     * Publish a new version of a template-based legal document using the latest template version and your
     * answers.
     *
     * @param string|null $companyName The company that offers the app, or your own name.
     * @param string|null $appName The name of your app or service as it will appear in the document. Can be left empty only if none of the included sections reference it.
     * @param string|null $appDescription One or two sentences, written the way they should read in the document.
     * @param string|null $contactEmail Where your users can reach you.
     * @param string|null $companyAddress Optional, on one line. If you leave it empty, the document won't show an address.
     * @param string|null $governingLaw The law that governs your terms, written to follow the words "the laws of", such as "England and Wales" or "the State of Delaware, USA".
     * @param int|null $minimumAge The youngest age, in years, at which someone may use your app.
     * @param list<string>|null $sections Select each section that applies to your app. Unselected sections are excluded from the document.
     * @param LegalPresentation|null $presentation How people agree to this document at sign-up: in the sentence above the sign-up button, or with a checkbox they must check. A privacy policy is always linked as a notice.
     * @param bool|null $mustAccept If yes, existing users must accept it the next time they sign in. New users accept it when they sign up either way.
     * @param string|null $changeNote One or two sentences. People who are asked to accept the new version see this, and it also appears in the list of versions.
     * @param bool|null $acceptsNotLegalAdvice Must be true to enable a template: you understand that our templates are a starting point and not legal advice. It is not stored, and publishing a later version ignores it.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function publishTemplateVersion(
        int $documentId,
        ?string $companyName = null,
        ?string $appName = null,
        ?string $appDescription = null,
        #[SensitiveParameter] ?string $contactEmail = null,
        ?string $companyAddress = null,
        ?string $governingLaw = null,
        ?int $minimumAge = null,
        ?array $sections = null,
        ?LegalPresentation $presentation = null,
        ?bool $mustAccept = null,
        ?string $changeNote = null,
        ?bool $acceptsNotLegalAdvice = null,
        ?string $idempotencyKey = null,
    ): LegalDocumentRecord|CustomerAreaRefusal {
        $body = [];
        if ($companyName !== null) {
            $body['company_name'] = $companyName;
        }
        if ($appName !== null) {
            $body['app_name'] = $appName;
        }
        if ($appDescription !== null) {
            $body['app_description'] = $appDescription;
        }
        if ($contactEmail !== null) {
            $body['contact_email'] = $contactEmail;
        }
        if ($companyAddress !== null) {
            $body['company_address'] = $companyAddress;
        }
        if ($governingLaw !== null) {
            $body['governing_law'] = $governingLaw;
        }
        if ($minimumAge !== null) {
            $body['minimum_age'] = $minimumAge;
        }
        if ($sections !== null) {
            $body['sections'] = $sections;
        }
        if ($presentation !== null) {
            $body['presentation'] = $presentation->value;
        }
        if ($mustAccept !== null) {
            $body['must_accept'] = $mustAccept;
        }
        if ($changeNote !== null) {
            $body['change_note'] = $changeNote;
        }
        if ($acceptsNotLegalAdvice !== null) {
            $body['accepts_not_legal_advice'] = $acceptsNotLegalAdvice;
        }
        $answer = $this->send(
            requestType: CurlRequestType::POST_JSON,
            path: "/legal/{$documentId}/template_version",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : LegalDocumentRecord::fromAnswer(answer: $answer);
    }

    /**
     * Update a legal document's title, how it is presented at sign-up, or whether it is shown at sign-up.
     *
     * @param string|null $title The name people see, such as "Terms of Service". Null leaves it as it is.
     * @param LegalPresentation|null $presentation How people agree to this document at sign-up: in the sentence above the sign-up button, or with a checkbox they must check. A privacy policy is always linked as a notice. Null leaves it as it is.
     * @param bool|null $shownAtSignUp Choose No to retire the document. Sign-up stops showing it and nobody is asked to accept it, but its pages and records are kept. Null leaves it as it is.
     * @param string|null $idempotencyKey A key of yours for this one change, such as a UUID: sent again with it within 10 minutes, the change is carried out once.
     */
    public function update(
        int $documentId,
        ?string $title = null,
        ?LegalPresentation $presentation = null,
        ?bool $shownAtSignUp = null,
        ?string $idempotencyKey = null,
    ): LegalDocumentRecord|CustomerAreaRefusal {
        $body = [];
        if ($title !== null) {
            $body['title'] = $title;
        }
        if ($presentation !== null) {
            $body['presentation'] = $presentation->value;
        }
        if ($shownAtSignUp !== null) {
            $body['shown_at_sign_up'] = $shownAtSignUp;
        }
        $answer = $this->send(
            requestType: CurlRequestType::PATCH_JSON,
            path: "/legal/{$documentId}",
            body: $body,
            idempotencyKey: $idempotencyKey,
        );
        return $answer instanceof CustomerAreaRefusal ? $answer : LegalDocumentRecord::fromAnswer(answer: $answer);
    }
}
