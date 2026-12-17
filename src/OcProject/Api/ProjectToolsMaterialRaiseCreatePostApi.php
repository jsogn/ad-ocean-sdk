<?php

namespace AdOceanSdk\OcProject\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 创建素材起量调控任务
 * @doc  https://open.oceanengine.com/labels/7/docs/1872041259727386
 */
class ProjectToolsMaterialRaiseCreatePostApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/oc_project/tools_material_raise/create/';

    protected RequestMethodEnum $method = RequestMethodEnum::POST;

    public function call(\AdOceanSdk\OcProject\Params\ProjectToolsMaterialRaiseCreatePostParams|RequestParamInterface|array $params = []): \AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseCreatePostResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseCreatePostResponse::from($response->toArray());
    }
}