<?php

namespace AdOceanSdk\OcProject\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 获取任务成本保障状态
 * @doc  https://open.oceanengine.com/labels/7/docs/1872133236794380
 */
class ProjectToolsCostProtectStatusGetApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/oc_project/tools/cost_protect_status/get/';

    protected RequestMethodEnum $method = RequestMethodEnum::GET;

    public function call(\AdOceanSdk\OcProject\Params\ProjectToolsCostProtectStatusGetParams|RequestParamInterface|array $params = []): \AdOceanSdk\OcProject\Response\ProjectToolsCostProtectStatusGetResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\OcProject\Response\ProjectToolsCostProtectStatusGetResponse::from($response->toArray());
    }
}