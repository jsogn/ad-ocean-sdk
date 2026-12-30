<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Params;

use AdOceanSdk\RequestParams;

class EbpRolePermissionGetGetParams extends RequestParams
{

    /**
     * @var array<int> $enterprise_organization_ids 要查询的升级版巨量引擎工作台组织 ID 列表，单次最多 10 个
     */
    public array $enterprise_organization_ids;

}