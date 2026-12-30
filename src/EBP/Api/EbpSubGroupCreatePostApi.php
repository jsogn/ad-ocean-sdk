<?php

namespace AdOceanSdk\EBP\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 工作台组织管理——创建子组织
 * @doc  https://open.oceanengine.com/labels/7/docs/1873739066289152
 */
class EbpSubGroupCreatePostApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/ebp/sub_group/create/';

    protected RequestMethodEnum $method = RequestMethodEnum::POST;

    public function call(\AdOceanSdk\EBP\Params\EbpSubGroupCreatePostParams|RequestParamInterface|array $params = []): \AdOceanSdk\EBP\Response\EbpSubGroupCreatePostResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\EBP\Response\EbpSubGroupCreatePostResponse::from($response->toArray());
    }
}