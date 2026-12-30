<?php

namespace AdOceanSdk\EBP\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 工作台组织管理——解绑账户
 * @doc  https://open.oceanengine.com/labels/7/docs/1873738023776650
 */
class EbpGroupBindAccountDeletePostApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/ebp/group_bind_account/delete/';

    protected RequestMethodEnum $method = RequestMethodEnum::POST;

    public function call(\AdOceanSdk\EBP\Params\EbpGroupBindAccountDeletePostParams|RequestParamInterface|array $params = []): \AdOceanSdk\EBP\Response\EbpGroupBindAccountDeletePostResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\EBP\Response\EbpGroupBindAccountDeletePostResponse::from($response->toArray());
    }
}