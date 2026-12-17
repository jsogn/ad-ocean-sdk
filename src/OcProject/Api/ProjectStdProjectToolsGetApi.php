<?php

namespace AdOceanSdk\OcProject\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 获取项目下剩余可建调控任务数量
 * @doc  https://open.oceanengine.com/labels/7/docs/1872130175108228
 */
class ProjectStdProjectToolsGetApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/oc_project/std_project/tools/get/';

    protected RequestMethodEnum $method = RequestMethodEnum::GET;

    public function call(\AdOceanSdk\OcProject\Params\ProjectStdProjectToolsGetParams|RequestParamInterface|array $params = []): \AdOceanSdk\OcProject\Response\ProjectStdProjectToolsGetResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\OcProject\Response\ProjectStdProjectToolsGetResponse::from($response->toArray());
    }
}