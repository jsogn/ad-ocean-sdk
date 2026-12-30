<?php

namespace AdOceanSdk\EBP\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc EBP用户角色接口权限查询
 * @doc  https://open.oceanengine.com/labels/7/docs/1872666215168064
 */
class EbpRolePermissionGetGetApi extends RequestApi
{
    protected string $address = 'open_api/2/ebp/role_permission/get/';

    protected RequestMethodEnum $method = RequestMethodEnum::GET;

    public function call(\AdOceanSdk\EBP\Params\EbpRolePermissionGetGetParams|RequestParamInterface|array $params = []): \AdOceanSdk\EBP\Response\EbpRolePermissionGetGetResponse
    {
        $response = parent::call($params);

        return \AdOceanSdk\EBP\Response\EbpRolePermissionGetGetResponse::from($response->toArray());
    }
}