<?php

namespace AdOceanSdk\OcProject\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 获取素材起量调控任务列表
 * @doc  https://open.oceanengine.com/labels/7/docs/1872033559772938
 */
class ProjectToolsMaterialRaiseGetApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/oc_project/tools_material_raise/get/';

    protected RequestMethodEnum $method = RequestMethodEnum::GET;

    public function call(\AdOceanSdk\OcProject\Params\ProjectToolsMaterialRaiseGetParams|RequestParamInterface|array $params = []): \AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseGetResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseGetResponse::from($response->toArray());
    }
}