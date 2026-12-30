<?php

namespace AdOceanSdk\EBP\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 工作台组织管理——绑定账户
 * @doc  https://open.oceanengine.com/labels/7/docs/1873739341685916
 */
class EbpGroupBindAccountCreatePostApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/ebp/group_bind_account/create/';

    protected RequestMethodEnum $method = RequestMethodEnum::POST;

    public function call(\AdOceanSdk\EBP\Params\EbpGroupBindAccountCreatePostParams|RequestParamInterface|array $params = []): \AdOceanSdk\EBP\Response\EbpGroupBindAccountCreatePostResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\EBP\Response\EbpGroupBindAccountCreatePostResponse::from($response->toArray());
    }
}