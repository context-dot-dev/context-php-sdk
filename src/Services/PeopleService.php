<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Client;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\Util;
use ContextDev\People\PersonEnrichParams\Company;
use ContextDev\People\PersonEnrichParams\Education;
use ContextDev\People\PersonEnrichParams\Location;
use ContextDev\People\PersonEnrichParams\Name;
use ContextDev\People\PersonEnrichParams\TimeoutOpts;
use ContextDev\People\PersonEnrichParams\Zdr;
use ContextDev\People\PersonEnrichResponse;
use ContextDev\People\PersonSearchParams\Filters;
use ContextDev\People\PersonSearchParams\Function_;
use ContextDev\People\PersonSearchParams\Mode;
use ContextDev\People\PersonSearchParams\Seniority;
use ContextDev\People\PersonSearchParams\Type;
use ContextDev\People\PersonSearchResponse;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\PeopleContract;

/**
 * Search 1 billion people, or turn a work email or profile URL into a full professional profile.
 *
 * @phpstan-import-type CompanyShape from \ContextDev\People\PersonEnrichParams\Company
 * @phpstan-import-type EducationShape from \ContextDev\People\PersonEnrichParams\Education
 * @phpstan-import-type LocationShape from \ContextDev\People\PersonEnrichParams\Location
 * @phpstan-import-type NameShape from \ContextDev\People\PersonEnrichParams\Name
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\People\PersonEnrichParams\TimeoutOpts
 * @phpstan-import-type FiltersShape from \ContextDev\People\PersonSearchParams\Filters
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class PeopleService implements PeopleContract
{
    /**
     * @api
     */
    public PeopleRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new PeopleRawService($client);
    }

    /**
     * @api
     *
     * Turn a work email, profile URL, or name into a full professional profile, with work history, education, and a match score from 0 to 100.
     *
     * You always get the best candidate, even a weak one, so set a score threshold. `not_found` results are free.
     *
     * @param Company|CompanyShape $company Company associated with the person. Send a `name`, a `domain`, or both.
     * @param list<Education|EducationShape> $education education history to help distinguish people with similar names
     * @param string $email Work email address of the person. Free and disposable email providers return 422.
     * @param Location|LocationShape $location Location associated with the person. Send at least one of `city`, `region`, or `country`.
     * @param Name|NameShape $name Name of the person. Without an email or profile URL, send `first`, `last`, and `company`, `education`, or `location`.
     * @param list<string> $socialURLs Public profile URLs for the person. One is enough to identify them.
     * @param list<string> $tags Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     * @param TimeoutOpts|TimeoutOptsShape $timeoutOpts how long to wait, and what to return when time runs out
     * @param Zdr|value-of<Zdr> $zdr `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function enrich(
        Company|array|null $company = null,
        ?array $education = null,
        ?string $email = null,
        Location|array|null $location = null,
        Name|array|null $name = null,
        ?array $socialURLs = null,
        ?array $tags = null,
        TimeoutOpts|array|null $timeoutOpts = null,
        Zdr|string|null $zdr = null,
        RequestOptions|array|null $requestOptions = null,
    ): PersonEnrichResponse {
        $params = Util::removeNulls(
            [
                'company' => $company,
                'education' => $education,
                'email' => $email,
                'location' => $location,
                'name' => $name,
                'socialURLs' => $socialURLs,
                'tags' => $tags,
                'timeoutOpts' => $timeoutOpts,
                'zdr' => $zdr,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->enrich(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Search 1 billion people in plain language, such as `VPs of sales at solar companies in California`, or with exact filters. Get their role, employer, skills, and profiles.
     *
     * Pages with no matches are free.
     *
     * @param string $query Describe the people you want, in plain language. Up to 500 characters in `fast` mode and 5000 in `ultra` mode.
     * @param Type|value-of<Type> $type Search with exact filters. Every result matches all of them.
     * @param string $cursor `next_cursor` from the previous page. Keep the same filters.
     * @param Filters|FiltersShape $filters filters every result must match
     * @param Mode|value-of<Mode> $mode `fast` (10 credits) matches role, location, and background. `ultra` (50 credits) checks every person against each part of your query and adds a `match` score. It can take up to 30 seconds, so set your client timeout to match.
     * @param list<string> $tags Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     * @param \ContextDev\People\PersonSearchParams\Zdr|value-of<\ContextDev\People\PersonSearchParams\Zdr> $zdr `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     * @param list<string> $cities cities people live in
     * @param list<string> $companyDomains Website domains of current employers to include, such as `stripe.com`.
     * @param list<string> $countries countries people live in, as ISO 3166-1 alpha-2 codes such as `US`
     * @param list<string> $excludedCompanyDomains website domains of current employers to exclude
     * @param list<Function_|value-of<Function_>> $functions job functions of the current role
     * @param list<string> $regions states or provinces people live in, by full name, such as `California`
     * @param list<Seniority|value-of<Seniority>> $seniorities seniority levels of the current role
     * @param list<string> $skills skills listed on the profile; any one matches
     * @param list<string> $titles Current job titles. A title matches when it contains every word of an entry, so `vp sales` matches `VP of Sales, EMEA`.
     * @param int $yearsOfExperienceMax maximum years of professional experience
     * @param int $yearsOfExperienceMin minimum years of professional experience
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function search(
        string $query,
        Type|string $type,
        ?string $cursor = null,
        Filters|array|null $filters = null,
        Mode|string $mode = 'fast',
        ?array $tags = null,
        \ContextDev\People\PersonSearchParams\Zdr|string|null $zdr = null,
        array $cities = [],
        ?array $companyDomains = null,
        array $countries = [],
        ?array $excludedCompanyDomains = null,
        array $functions = [],
        array $regions = [],
        array $seniorities = [],
        array $skills = [],
        array $titles = [],
        ?int $yearsOfExperienceMax = null,
        ?int $yearsOfExperienceMin = null,
        RequestOptions|array|null $requestOptions = null,
    ): PersonSearchResponse {
        $params = Util::removeNulls(
            [
                'query' => $query,
                'cursor' => $cursor,
                'filters' => $filters,
                'mode' => $mode,
                'tags' => $tags,
                'type' => $type,
                'zdr' => $zdr,
                'cities' => $cities,
                'companyDomains' => $companyDomains,
                'countries' => $countries,
                'excludedCompanyDomains' => $excludedCompanyDomains,
                'functions' => $functions,
                'regions' => $regions,
                'seniorities' => $seniorities,
                'skills' => $skills,
                'titles' => $titles,
                'yearsOfExperienceMax' => $yearsOfExperienceMax,
                'yearsOfExperienceMin' => $yearsOfExperienceMin,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->search(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
