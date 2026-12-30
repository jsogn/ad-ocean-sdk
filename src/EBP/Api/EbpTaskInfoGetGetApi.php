<?php

namespace AdOceanSdk\EBP\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 查看异步任务执行进度/结果
 * @doc  https://open.oceanengine.com/labels/7/docs/1873739525036032
 */
class EbpTaskInfoGetGetApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/ebp/task_info/get/';

    protected RequestMethodEnum $method = RequestMethodEnum::GET;

    public function call(\AdOceanSdk\EBP\Params\EbpTaskInfoGetGetParams|RequestParamInterface|array $params = []): \AdOceanSdk\EBP\Response\EbpTaskInfoGetGetResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\EBP\Response\EbpTaskInfoGetGetResponse::from($response->toArray());
    }
}