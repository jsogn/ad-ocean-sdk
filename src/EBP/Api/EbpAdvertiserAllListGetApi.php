<?php

namespace AdOceanSdk\EBP\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 获取升级版巨量引擎工作台下全量账户
 * @doc  https://open.oceanengine.com/labels/7/docs/1877181848465418
 */
class EbpAdvertiserAllListGetApi extends RequestApi
{
    protected string $address = 'open_api/v3.0/ebp/advertiser_all/list/';

    protected RequestMethodEnum $method = RequestMethodEnum::GET;

    public function call(\AdOceanSdk\EBP\Params\EbpAdvertiserAllListGetParams|RequestParamInterface|array $params = []): \AdOceanSdk\EBP\Response\EbpAdvertiserAllListGetResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\EBP\Response\EbpAdvertiserAllListGetResponse::from($response->toArray());
    }
}