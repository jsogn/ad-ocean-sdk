<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Params;

use AdOceanSdk\RequestParams;

class EbpAdvBindGroupGetGetParams extends RequestParams
{

    /**
     * @var int $advertiser_id 投放账户ID
     */
    public int $advertiser_id;

    /**
     * @var string $query_type 查询组织层级方式，可选值: DIRECT 查询直接挂接的组织ROOT 查询最上层根节点组织
     */
    public string $query_type;

    /**
     * @var array<string> $group_type 可选值（不传时，查全部类型组织）: BP_NORMAL 旧BP平台组织BP_SVIP 旧BP平台SVIP组织EBP 升级版平台组织
     */
    public array $group_type;

}