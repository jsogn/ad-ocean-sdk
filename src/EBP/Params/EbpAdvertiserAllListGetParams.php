<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Params;

use AdOceanSdk\RequestParams;

class EbpAdvertiserAllListGetParams extends RequestParams
{

    /**
     * @var int $enterprise_organization_id EBP组织ID
     */
    public int $enterprise_organization_id;

    /**
     * @var string $account_type 查询的账户类型 可选值: AD 巨量营销账户LOCAL 巨量本地推账户QIANCHUAN 巨量千川账户
     */
    public string $account_type;

    /**
     * @var string $query_type 默认为查节点直连绑定账户 可选值: DIRECT 只查询直接绑定的账户TRAVERSE 查询直接绑定账户+下级组织绑定账户
     */
    public string $query_type;

    /**
     * @var bool $is_active 是否只查活跃账户
     */
    public bool $is_active;

    /**
     * @var string $cursor 游标信息，每次返回一批数据，想继续查后批次数据，需要将上批次返回结果里cusor做为入参继续查询。
     */
    public string $cursor;

}