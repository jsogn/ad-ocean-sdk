<?php

namespace AdOceanSdk\OcProject\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 获取项目/调控任务保障历史列表
 * @doc  https://open.oceanengine.com/labels/7/docs/1872131888860160
 */
class ProjectToolsCompensateHistoryListGetApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/oc_project/tools/compensate_history_list/get/';

    protected RequestMethodEnum $method = RequestMethodEnum::GET;

    public function call(\AdOceanSdk\OcProject\Params\ProjectToolsCompensateHistoryListGetParams|RequestParamInterface|array $params = []): \AdOceanSdk\OcProject\Response\ProjectToolsCompensateHistoryListGetResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\OcProject\Response\ProjectToolsCompensateHistoryListGetResponse::from($response->toArray());
    }
}