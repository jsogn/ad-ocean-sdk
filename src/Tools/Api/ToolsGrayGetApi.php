<?php

namespace AdOceanSdk\Tools\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 查询白名单能力
 * @doc  https://open.oceanengine.com/labels/7/docs/1763407285579840
 */
class ToolsGrayGetApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/tools/gray/get/';

    protected RequestMethodEnum $method = RequestMethodEnum::GET;

    public function call(\AdOceanSdk\Tools\Params\ToolsGrayGetParams|RequestParamInterface|array $params = []): \AdOceanSdk\Tools\Response\ToolsGrayGetResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\Tools\Response\ToolsGrayGetResponse::from($response->toArray());
    }
}