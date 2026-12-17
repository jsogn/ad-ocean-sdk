<?php

namespace AdOceanSdk\OcProject\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 删除素材起量调控任务
 * @doc  https://open.oceanengine.com/labels/7/docs/1872038932102156
 */
class ProjectToolsMaterialRaiseDeletePostApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/oc_project/tools_material_raise/delete/';

    protected RequestMethodEnum $method = RequestMethodEnum::POST;

    public function call(\AdOceanSdk\OcProject\Params\ProjectToolsMaterialRaiseDeletePostParams|RequestParamInterface|array $params = []): \AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseDeletePostResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseDeletePostResponse::from($response->toArray());
    }
}