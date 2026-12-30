<?php

namespace AdOceanSdk\EBP\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 工作台组织管理——组织内账户转移
 * @doc  https://open.oceanengine.com/labels/7/docs/1873738841264328
 */
class EbpGroupBindAccountUpdatePostApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/ebp/group_bind_account/update/';

    protected RequestMethodEnum $method = RequestMethodEnum::POST;

    public function call(\AdOceanSdk\EBP\Params\EbpGroupBindAccountUpdatePostParams|RequestParamInterface|array $params = []): \AdOceanSdk\EBP\Response\EbpGroupBindAccountUpdatePostResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\EBP\Response\EbpGroupBindAccountUpdatePostResponse::from($response->toArray());
    }
}