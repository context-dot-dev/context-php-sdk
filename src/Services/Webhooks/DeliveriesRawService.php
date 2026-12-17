<?php

declare(strict_types=1);

namespace ContextDev\Services\Webhooks;

use ContextDev\Client;
use ContextDev\Core\Contracts\BaseResponse;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\Util;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\Webhooks\DeliveriesRawContract;
use ContextDev\Webhooks\Deliveries\DeliveryGetResponse;
use ContextDev\Webhooks\Deliveries\DeliveryListAttemptsParams;
use ContextDev\Webhooks\Deliveries\DeliveryListAttemptsResponse;
use ContextDev\Webhooks\Deliveries\DeliveryListParams;
use ContextDev\Webhooks\Deliveries\DeliveryListParams\Status;
use ContextDev\Webhooks\Deliveries\DeliveryListParams\Type;
use ContextDev\Webhooks\Deliveries\DeliveryListResponse;
use ContextDev\Webhooks\Deliveries\DeliveryRetrieveParams;
use ContextDev\Webhooks\Deliveries\DeliveryRetryParams;
use ContextDev\Webhooks\Deliveries\DeliveryRetryResponse;

/**
 * See every webhook delivery for your batches and monitors, and resend the ones you missed.
 *
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class DeliveriesRawService implements DeliveriesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Find out whether a webhook arrived, what happened on the last attempt, and when the next retry is due.
     *
     * @param string $deliveryID ID of the delivery
     * @param array{tags?: list<string>}|DeliveryRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DeliveryGetResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $deliveryID,
        array|DeliveryRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = DeliveryRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['webhooks/deliveries/%1$s', $deliveryID],
            query: $parsed,
            options: $options,
            convert: DeliveryGetResponse::class,
        );
    }

    /**
     * @api
     *
     * See every webhook sent for your batches or monitors in the last 30 days, newest first. Filter by source, status, or time.
     *
     * @param array{
     *   type: Type|value-of<Type>,
     *   batchID?: string,
     *   createdAfter?: \DateTimeInterface,
     *   cursor?: string,
     *   limit?: int,
     *   status?: Status|value-of<Status>,
     *   tags?: list<string>,
     *   monitorID?: string,
     *   runID?: string,
     * }|DeliveryListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DeliveryListResponse>
     *
     * @throws APIException
     */
    public function list(
        array|DeliveryListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = DeliveryListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'webhooks/deliveries',
            body: (object) $parsed,
            options: $options,
            convert: DeliveryListResponse::class,
        );
    }

    /**
     * @api
     *
     * See every attempt to deliver a webhook, newest first, with the status code or error from your endpoint.
     *
     * @param string $deliveryID ID of the delivery
     * @param array{
     *   cursor?: string, limit?: int, tags?: list<string>
     * }|DeliveryListAttemptsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DeliveryListAttemptsResponse>
     *
     * @throws APIException
     */
    public function listAttempts(
        string $deliveryID,
        array|DeliveryListAttemptsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = DeliveryListAttemptsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['webhooks/deliveries/%1$s/attempts', $deliveryID],
            query: $parsed,
            options: $options,
            convert: DeliveryListAttemptsResponse::class,
        );
    }

    /**
     * @api
     *
     * Missed a webhook? Resend the original payload to your current URL, signed with your current secret. Available for 7 days after the event.
     *
     * @param string $deliveryID path param: ID of the delivery
     * @param array{
     *   force?: bool, tags?: list<string>, idempotencyKey?: string
     * }|DeliveryRetryParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DeliveryRetryResponse>
     *
     * @throws APIException
     */
    public function retry(
        string $deliveryID,
        array|DeliveryRetryParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = DeliveryRetryParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['idempotencyKey' => 'Idempotency-Key'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['webhooks/deliveries/%1$s/retry', $deliveryID],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: DeliveryRetryResponse::class,
        );
    }
}
