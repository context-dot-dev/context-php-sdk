<?php

declare(strict_types=1);

namespace ContextDev\Services\Browser;

use ContextDev\Browser\Profiles\ProfileListResponse;
use ContextDev\Client;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\Util;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\Browser\ProfilesContract;

/**
 * See the saved sign-ins your organization can scrape with.
 *
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class ProfilesService implements ProfilesContract
{
    /**
     * @api
     */
    public ProfilesRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ProfilesRawService($client);
    }

    /**
     * @api
     *
     * See every saved sign-in your organization can scrape with, newest first. Pass a profile's `id` to `POST /web/scrape` as `sharedParams.profile.profileId` to scrape as that user.
     *
     * @param string $cursor Cursor from the previous page's `next_cursor`. Omit for the first page.
     * @param int $limit maximum number of profiles to return per page
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        ?string $cursor = null,
        int $limit = 25,
        RequestOptions|array|null $requestOptions = null,
    ): ProfileListResponse {
        $params = Util::removeNulls(['cursor' => $cursor, 'limit' => $limit]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
