<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// 所需转移账户列表，上限5个
class EbpGroupBindAccountUpdatePostParamAccountsData extends Data
{

    /**
     * @var string $account_type 账户的业务线 可选值: AD 巨量营销账户DOU_PLUS DOU+账户LOCAL 巨量本地推账户QIANCHUAN 巨量千川账户STAR 巨量星图账户
     */
    public string $account_type;

    /**
     * @var array<int> $account_ids 通过指定账户进行转移，上限1000个传入业务账户ID需与account_type对应与group_queries同时传入时取并集
     */
    public array $account_ids;

    /**
     * @var array<\AdOceanSdk\EBP\Data\EbpGroupBindAccountUpdatePostParamAccountsGroupQueriesData> $group_queries 通过全选组织下所有账户转移，上限5个全选组织时group_id和query_type必填
     */
    public array $group_queries;

}