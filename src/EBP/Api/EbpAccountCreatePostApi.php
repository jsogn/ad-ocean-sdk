<?php

namespace AdOceanSdk\EBP\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 工作台组织下创建账户
 * @doc  https://open.oceanengine.com/labels/7/docs/1873739173952896
 */
class EbpAccountCreatePostApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/ebp/account/create/';

    protected RequestMethodEnum $method = RequestMethodEnum::POST;

    public function call(\AdOceanSdk\EBP\Params\EbpAccountCreatePostParams|RequestParamInterface|array $params = []): \AdOceanSdk\EBP\Response\EbpAccountCreatePostResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\EBP\Response\EbpAccountCreatePostResponse::from($response->toArray());
    }
}