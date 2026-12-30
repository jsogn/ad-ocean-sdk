<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// 通过全选组织下所有账户转移，上限5个全选组织时group_id和query_type必填
class EbpGroupBindAccountUpdatePostParamAccountsGroupQueriesData extends Data
{

    /**
     * @var int $group_id 全选的组织ID
     */
    public int $group_id;

    /**
     * @var string $query_type 全选组织下账户范围，可选值: DIRECT 只查询直接绑定的账户TRAVERSE 查询直接绑定账户+下级组织绑定账户
     */
    public string $query_type;

}