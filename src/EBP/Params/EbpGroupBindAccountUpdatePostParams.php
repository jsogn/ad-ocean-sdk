<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Params;

use AdOceanSdk\RequestParams;

class EbpGroupBindAccountUpdatePostParams extends RequestParams
{

    /**
     * @var int $enterprise_organization_id 工作台组织账户ID
     */
    public int $enterprise_organization_id;

    /**
     * @var int $to_group_id 目标组织节点ID
     */
    public int $to_group_id;

    /**
     * @var array<\AdOceanSdk\EBP\Data\EbpGroupBindAccountUpdatePostParamAccountsData> $accounts 所需转移账户列表，上限5个
     */
    public array $accounts;

}