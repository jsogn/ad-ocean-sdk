<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// 选择需要解绑的账户范围
class EbpGroupBindAccountDeletePostParamAccountsData extends Data
{

    /**
     * @var string $account_type 账户的业务线，可选值: AD 巨量营销账户DOU_PLUS DOU+账户LOCAL 巨量本地推账户QIANCHUAN 巨量千川账户STAR 巨量星图
     */
    public string $account_type;

    /**
     * @var array<int> $account_ids 通过指定业务账户ID解绑，单次传入上限1000个传入业务账户ID需与account_type对应与group_queries同时传入时取并集
     */
    public array $account_ids;

    /**
     * @var array<\AdOceanSdk\EBP\Data\EbpGroupBindAccountDeletePostParamAccountsGroupQueriesData> $group_queries 通过全选组织下所有账户解绑全选组织时group_id和query_type必填
     */
    public array $group_queries;

}