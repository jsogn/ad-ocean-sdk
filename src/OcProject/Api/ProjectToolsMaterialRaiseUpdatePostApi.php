<?php

namespace AdOceanSdk\OcProject\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 编辑素材起量调控任务NEW
 * @doc  https://open.oceanengine.com/labels/7/docs/1883614245400586
 */
class ProjectToolsMaterialRaiseUpdatePostApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/oc_project/tools_material_raise/update/';

    protected RequestMethodEnum $method = RequestMethodEnum::POST;

    public function call(\AdOceanSdk\OcProject\Params\ProjectToolsMaterialRaiseUpdatePostParams|RequestParamInterface|array $params = []): \AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseUpdatePostResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseUpdatePostResponse::from($response->toArray());
    }
}