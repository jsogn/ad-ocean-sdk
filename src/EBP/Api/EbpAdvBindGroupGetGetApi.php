<?php

namespace AdOceanSdk\EBP\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 工作台组织管理——查看账户绑定组织
 * @doc  https://open.oceanengine.com/labels/7/docs/1873740163136728
 */
class EbpAdvBindGroupGetGetApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/ebp/adv_bind_group/get/';

    protected RequestMethodEnum $method = RequestMethodEnum::GET;

    public function call(\AdOceanSdk\EBP\Params\EbpAdvBindGroupGetGetParams|RequestParamInterface|array $params = []): \AdOceanSdk\EBP\Response\EbpAdvBindGroupGetGetResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\EBP\Response\EbpAdvBindGroupGetGetResponse::from($response->toArray());
    }
}