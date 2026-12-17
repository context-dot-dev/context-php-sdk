<?php

declare(strict_types=1);

namespace ContextDev\Services\Browser;

use ContextDev\Browser\Profiles\ProfileListParams;
use ContextDev\Browser\Profiles\ProfileListResponse;
use ContextDev\Client;
use ContextDev\Core\Contracts\BaseResponse;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\Browser\ProfilesRawContract;

/**
 * See the saved sign-ins your organization can scrape with.
 *
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class ProfilesRawService implements ProfilesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * See every saved sign-in your organization can scrape with, newest first. Pass a profile's `id` to `POST /web/scrape` as `sharedParams.profile.profileId` to scrape as that user.
     *
     * @param array{cursor?: string, limit?: int}|ProfileListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ProfileListResponse>
     *
     * @throws APIException
     */
    public function list(
        array|ProfileListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ProfileListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'org/browser/profiles',
            query: $parsed,
            options: $options,
            convert: ProfileListResponse::class,
        );
    }
}
